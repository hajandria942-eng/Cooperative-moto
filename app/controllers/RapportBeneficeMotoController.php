<?php

namespace App\Controllers;

use App\Models\RapportBeneficeMotoModel;
use Flight;
use PDO;

class RapportBeneficeMotoController
{
    public function index(): void
    {
        $db = Flight::get('db');
        if (!$db instanceof PDO) {
            Flight::response()->status(503);
            Flight::render('rapports_benefice_moto', ['lignes' => [], 'erreur' => 'Base de données indisponible.']);
            return;
        }

        $model = new RapportBeneficeMotoModel($db);
        Flight::render('rapports_benefice_moto', ['lignes' => $model->findRows()]);
    }
}