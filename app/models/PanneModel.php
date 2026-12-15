<?php

namespace App\Models;

use PDO;

class PanneModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findMotos(): array
    {
        return $this->db->query(
            'SELECT id, immatriculation, modele FROM motos ORDER BY immatriculation'
        )->fetchAll();
    }

    public function motoExists(int $motoId): bool
    {
        $statement = $this->db->prepare('SELECT EXISTS(SELECT 1 FROM motos WHERE id = ?)');
        $statement->execute([$motoId]);

        return (bool) $statement->fetchColumn();
    }

    public function save(int $motoId, string $dateDebut, string $dateFin, ?string $motif): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO pannes (moto_id, date_debut, date_fin, motif) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$motoId, $dateDebut, $dateFin, $motif]);
    }

    public function findMotosAvailableOn(string $date): array
    {
        $sql = 'SELECT m.id, m.immatriculation, m.modele
                FROM motos m
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM pannes p
                    WHERE p.moto_id = m.id
                      AND DATE(?) BETWEEN DATE(p.date_debut) AND DATE(p.date_fin)
                )
                ORDER BY m.immatriculation';
        $statement = $this->db->prepare($sql);
        $statement->execute([$date]);

        return $statement->fetchAll();
    }

    public function monthlyRates(int $year): array
    {
        $startDate = sprintf('%04d-01-01', $year);
        $endDate = sprintf('%04d-12-31', $year);
        $sql = 'WITH RECURSIVE calendrier(jour) AS (
                    SELECT CAST(? AS DATE)
                    UNION ALL
                    SELECT DATE_ADD(jour, INTERVAL 1 DAY)
                    FROM calendrier
                    WHERE jour < CAST(? AS DATE)
                ),
                mois AS (
                    SELECT DISTINCT MONTH(jour) AS numero_mois
                    FROM calendrier
                ),
                jours_panne AS (
                    SELECT DISTINCT p.moto_id, c.jour, MONTH(c.jour) AS numero_mois
                    FROM pannes p
                    JOIN calendrier c
                      ON c.jour BETWEEN DATE(p.date_debut) AND DATE(p.date_fin)
                ),
                totaux AS (
                    SELECT moto_id, numero_mois, COUNT(*) AS jours_panne
                    FROM jours_panne
                    GROUP BY moto_id, numero_mois
                )
                SELECT m.id AS moto_id,
                       m.immatriculation,
                       mois.numero_mois,
                       COALESCE(t.jours_panne, 0) AS jours_panne,
                       ROUND(COALESCE(t.jours_panne, 0) * 100.0 / 25.0, 2) AS taux_panne_pct
                FROM motos m
                CROSS JOIN mois
                LEFT JOIN totaux t
                  ON t.moto_id = m.id
                 AND t.numero_mois = mois.numero_mois
                ORDER BY mois.numero_mois, m.immatriculation';
        $statement = $this->db->prepare($sql);
        $statement->execute([$startDate, $endDate]);

        return $statement->fetchAll();
    }
}
