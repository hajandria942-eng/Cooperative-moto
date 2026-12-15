<?php

namespace App\Models;

use PDO;

class RapportRentablesModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findRows(): array
    {
        $sql = "WITH classees AS (
                    SELECT DATE(t.date_debut) AS jour,
                           t.id AS tournee_id,
                           m.immatriculation AS moto,
                           CONCAT(l.nom, ' ', l.prenom) AS livreur,
                           z.nom AS zone,
                           t.recette - t.carburant AS benefice,
                           ROW_NUMBER() OVER (
                               PARTITION BY DATE(t.date_debut)
                               ORDER BY t.recette - t.carburant DESC, t.id
                           ) AS rang
                    FROM tournees t
                    JOIN motos m ON m.id = t.moto_id
                    JOIN livreurs l ON l.id = t.livreur_id
                    JOIN zones_livraison z ON z.id = t.zone_id
                )
                SELECT jour, tournee_id, moto, livreur, zone, benefice
                FROM classees
                WHERE rang = 1
                ORDER BY jour";

        return $this->db->query($sql)->fetchAll();
    }
}