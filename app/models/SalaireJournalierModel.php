<?php

namespace App\Models;

use DateTimeImmutable;
use DomainException;
use PDO;

class SalaireJournalierModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findForDate(string $date): array
    {
        $sql = 'SELECT sj.*,
                       CONCAT(l.nom, \' \', l.prenom) AS livreur,
                       m.immatriculation,
                       sj.taux_applique * 100 AS taux_pourcentage
                FROM salaires_journaliers sj
                JOIN livreurs l ON l.id = sj.livreur_id
                JOIN motos m ON m.id = sj.moto_id
                WHERE sj.date_jour = ?
                ORDER BY l.nom, l.prenom, m.immatriculation';
        $statement = $this->db->prepare($sql);
        $statement->execute([$date]);

        return $statement->fetchAll();
    }

    public function generateForDate(
        string $date,
        VersementMinimumModel $minimumModel,
        ParametreSalaireModel $parametreModel
    ): int {
        $dayStart = $date . ' 00:00:00';
        $dayEnd = (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d H:i:s');

        $this->db->beginTransaction();
        try {
            $assignmentsSql = 'SELECT affectations.livreur_id, affectations.moto_id, versements.versement
                               FROM (
                                   SELECT DISTINCT livreur_id, moto_id
                                   FROM tournees
                                   WHERE date_debut >= ? AND date_debut < ?
                               ) AS affectations
                               JOIN (
                                   SELECT moto_id, SUM(recette) AS versement
                                   FROM tournees
                                   WHERE date_debut >= ? AND date_debut < ?
                                   GROUP BY moto_id
                               ) AS versements ON versements.moto_id = affectations.moto_id
                               ORDER BY affectations.moto_id, affectations.livreur_id';
            $assignmentsStatement = $this->db->prepare($assignmentsSql);
            $assignmentsStatement->execute([$dayStart, $dayEnd, $dayStart, $dayEnd]);
            $assignments = $assignmentsStatement->fetchAll();

            if ($assignments === []) {
                $this->db->commit();
                return 0;
            }

            $existingStatement = $this->db->prepare(
                'SELECT livreur_id, moto_id FROM salaires_journaliers WHERE date_jour = ?'
            );
            $existingStatement->execute([$date]);
            $existing = [];
            foreach ($existingStatement->fetchAll() as $row) {
                $existing[(int) $row['livreur_id'] . ':' . (int) $row['moto_id']] = true;
            }

            $newAssignments = array_values(array_filter(
                $assignments,
                static fn(array $assignment): bool =>
                    !isset($existing[(int) $assignment['livreur_id'] . ':' . (int) $assignment['moto_id']])
            ));

            if ($newAssignments === []) {
                $this->db->commit();
                return 0;
            }

            $minimums = [];
            foreach ($minimumModel->findAll() as $row) {
                if ($row['montant_min'] !== null) {
                    $minimums[(int) $row['moto_id']] = (string) $row['montant_min'];
                }
            }

            foreach ($newAssignments as $assignment) {
                if (!isset($minimums[(int) $assignment['moto_id']])) {
                    throw new DomainException(
                        'Aucun versement minimum n’est configuré pour une moto utilisée ce jour-là.'
                    );
                }
            }

            $parametres = $parametreModel->findEffectiveOn($date);
            if ($parametres === null) {
                throw new DomainException(
                    'Aucun taux de salaire n’est configuré à la date du calcul.'
                );
            }

            $insert = $this->db->prepare(
                'INSERT INTO salaires_journaliers
                    (livreur_id, moto_id, date_jour, versement, minimum_applique, taux_applique, salaire)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $created = 0;
            foreach ($newAssignments as $assignment) {
                $motoId = (int) $assignment['moto_id'];
                $minimum = $minimums[$motoId];
                $calculation = self::calculateSalary(
                    (string) $assignment['versement'],
                    $minimum,
                    (string) $parametres['taux_inferieur'],
                    (string) $parametres['taux_superieur']
                );
                $insert->execute([
                    (int) $assignment['livreur_id'],
                    $motoId,
                    $date,
                    (string) $assignment['versement'],
                    $minimum,
                    $calculation['taux_applique'],
                    $calculation['salaire'],
                ]);
                $created++;
            }

            $this->db->commit();
            return $created;
        } finally {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
        }
    }

    public static function calculateSalary(
        string $versement,
        string $minimum,
        string $tauxInferieur,
        string $tauxSuperieur
    ): array {
        $tauxApplique = self::toCents($versement) >= self::toCents($minimum)
            ? $tauxSuperieur
            : $tauxInferieur;
        $tauxBasisPoints = (int) round((float) $tauxApplique * 10000);
        $salaireCents = intdiv(self::toCents($versement) * $tauxBasisPoints + 5000, 10000);

        return [
            'taux_applique' => $tauxApplique,
            'salaire' => self::fromCents($salaireCents),
        ];
    }

    private static function toCents(string $amount): int
    {
        [$units, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $fraction = str_pad(substr($fraction, 0, 2), 2, '0');

        return (int) $units * 100 + (int) $fraction;
    }

    private static function fromCents(int $amount): string
    {
        return intdiv($amount, 100) . '.' . str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }
}
