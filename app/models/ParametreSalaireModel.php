<?php

namespace App\Models;

use PDO;

class ParametreSalaireModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT * FROM parametres_salaires ORDER BY date_effective DESC'
        )->fetchAll();
    }

    public function findEffectiveOn(string $date): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM parametres_salaires
             WHERE date_effective <= ?
             ORDER BY date_effective DESC
             LIMIT 1'
        );
        $statement->execute([$date]);

        return $statement->fetch() ?: null;
    }

    public function save(string $dateEffective, string $tauxInferieur, string $tauxSuperieur): void
    {
        $sql = 'INSERT INTO parametres_salaires
                    (date_effective, taux_inferieur, taux_superieur)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    taux_inferieur = VALUES(taux_inferieur),
                    taux_superieur = VALUES(taux_superieur)';
        $statement = $this->db->prepare($sql);
        $statement->execute([$dateEffective, $tauxInferieur, $tauxSuperieur]);
    }
}
