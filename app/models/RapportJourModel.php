<?php

namespace App\Models;

use PDO;

class RapportJourModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findRows(): array
    {
        $sql = "SELECT DATE(t.date_debut) AS jour,
                       m.immatriculation AS moto,
                       CONCAT(l.nom, ' ', l.prenom) AS livreur,
                       SUM(t.distance_km) AS km,
                       SUM(t.recette) AS recette,
                       SUM(t.carburant) AS carburant
                FROM tournees t
                JOIN motos m ON m.id = t.moto_id
                JOIN livreurs l ON l.id = t.livreur_id
                GROUP BY DATE(t.date_debut), m.id, l.id
                ORDER BY jour, moto, livreur";

        return $this->db->query($sql)->fetchAll();
    }
}