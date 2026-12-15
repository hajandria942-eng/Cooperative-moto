<?php

namespace App\Controllers;

use App\Models\RapportJourModel;
use Flight;
use PDO;

class RapportJourController
{
    public function index(): void
    {
        $db = Flight::get('db');
        if (!$db instanceof PDO) {
            Flight::response()->status(503);
            Flight::render('rapports_jour', ['lignes' => [], 'erreur' => 'Base de données indisponible.']);
            return;
        }

        $model = new RapportJourModel($db);
        Flight::render('rapports_jour', ['lignes' => $model->findRows()]);
    }
}