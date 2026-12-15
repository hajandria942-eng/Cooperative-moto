<?php

namespace App\Controllers;

use App\Models\RapportRentablesModel;
use Flight;
use PDO;

class RapportRentablesController
{
    public function index(): void
    {
        $db = Flight::get('db');
        if (!$db instanceof PDO) {
            Flight::response()->status(503);
            Flight::render('rapports_rentables', ['lignes' => [], 'erreur' => 'Base de données indisponible.']);
            return;
        }

        $model = new RapportRentablesModel($db);
        Flight::render('rapports_rentables', ['lignes' => $model->findRows()]);
    }
}