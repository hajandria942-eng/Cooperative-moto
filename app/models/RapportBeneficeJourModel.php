<?php

namespace App\Models;

use PDO;

class RapportBeneficeJourModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findRows(): array
    {
        $sql = "SELECT DATE(t.date_debut) AS jour,
                       SUM(t.recette - t.carburant) AS benefice
                FROM tournees t
                GROUP BY DATE(t.date_debut)
                ORDER BY jour";

        return $this->db->query($sql)->fetchAll();
    }
}