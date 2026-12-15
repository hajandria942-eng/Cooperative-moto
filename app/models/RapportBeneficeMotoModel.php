<?php

namespace App\Models;

use PDO;

class RapportBeneficeMotoModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findRows(): array
    {
        $sql = "SELECT m.immatriculation AS moto,
                       SUM(t.recette - t.carburant) AS benefice
                FROM tournees t
                JOIN motos m ON m.id = t.moto_id
                GROUP BY m.id
                ORDER BY benefice DESC";

        return $this->db->query($sql)->fetchAll();
    }
}