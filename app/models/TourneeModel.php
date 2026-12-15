<?php

namespace App\Models;

use DomainException;
use PDO;

class TourneeModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findLivreurs(): array
    {
        return $this->db->query('SELECT id, nom, prenom FROM livreurs ORDER BY nom, prenom')->fetchAll();
    }

    public function findMotos(): array
    {
        return $this->db->query('SELECT id, immatriculation FROM motos ORDER BY immatriculation')->fetchAll();
    }

    public function findDepots(): array
    {
        return $this->db->query('SELECT id, nom FROM depots ORDER BY nom')->fetchAll();
    }

    public function findZones(): array
    {
        return $this->db->query('SELECT id, nom FROM zones_livraison ORDER BY nom')->fetchAll();
    }

    public function referencesExist(int $livreurId, int $motoId, int $depotId, int $zoneId): bool
    {
        $sql = 'SELECT
                    EXISTS(SELECT 1 FROM livreurs WHERE id = ?) AND
                    EXISTS(SELECT 1 FROM motos WHERE id = ?) AND
                    EXISTS(SELECT 1 FROM depots WHERE id = ?) AND
                    EXISTS(SELECT 1 FROM zones_livraison WHERE id = ?)';
        $statement = $this->db->prepare($sql);
        $statement->execute([$livreurId, $motoId, $depotId, $zoneId]);

        return (bool) $statement->fetchColumn();
    }

    public function livreurUsesDifferentMoto(
        int $livreurId,
        int $motoId,
        string $dateDebut,
        string $dateFin
    ): bool {
        $sql = 'SELECT EXISTS (
                    SELECT 1
                    FROM tournees
                    WHERE livreur_id = ?
                      AND moto_id <> ?
                      AND date_debut < ?
                      AND date_fin > ?
                )';
        $statement = $this->db->prepare($sql);
        $statement->execute([$livreurId, $motoId, $dateFin, $dateDebut]);

        return (bool) $statement->fetchColumn();
    }

    public function save(array $tournee): void
    {
        $distanceStatement = $this->db->prepare(
            'SELECT distance_km FROM distances_trajets WHERE depot_id = ? AND zone_id = ?'
        );
        $distanceStatement->execute([$tournee['depot_id'], $tournee['zone_id']]);
        $distance = $distanceStatement->fetchColumn();

        if ($distance === false) {
            throw new DomainException('Aucune distance n’est définie pour ce dépôt et cette zone.');
        }

        $values = [
            $tournee['date_debut'],
            $tournee['date_fin'],
            $tournee['recette'],
            $tournee['carburant'],
            $tournee['moto_id'],
            $tournee['livreur_id'],
            $tournee['depot_id'],
            $tournee['zone_id'],
            $distance,
        ];

        $sql = 'INSERT INTO tournees
                    (date_debut, date_fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id, distance_km)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $statement = $this->db->prepare($sql);
        $statement->execute($values);
    }
}
