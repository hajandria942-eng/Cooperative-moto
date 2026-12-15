<?php

namespace App\Models;

use PDO;

class VersementMinimumModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findAll(): array
    {
        $sql = 'SELECT m.id AS moto_id, m.immatriculation, vm.montant_min
                FROM motos m
                LEFT JOIN versements_minimums vm ON vm.moto_id = m.id
                ORDER BY m.immatriculation';

        return $this->db->query($sql)->fetchAll();
    }

    public function motoExists(int $motoId): bool
    {
        $statement = $this->db->prepare('SELECT EXISTS(SELECT 1 FROM motos WHERE id = ?)');
        $statement->execute([$motoId]);

        return (bool) $statement->fetchColumn();
    }

    public function save(int $motoId, string $montantMinimum): void
    {
        $sql = 'INSERT INTO versements_minimums (moto_id, montant_min)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE montant_min = VALUES(montant_min)';
        $statement = $this->db->prepare($sql);
        $statement->execute([$motoId, $montantMinimum]);
    }
}
