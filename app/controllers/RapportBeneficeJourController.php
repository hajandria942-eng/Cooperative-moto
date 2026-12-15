<?php

namespace App\Controllers;

use App\Models\RapportBeneficeJourModel;
use Flight;
use PDO;

class RapportBeneficeJourController
{
    public function index(): void
    {
        $db = Flight::get('db');
        if (!$db instanceof PDO) {
            Flight::response()->status(503);
            Flight::render('rapports_benefice_jour', ['lignes' => [], 'erreur' => 'Base de données indisponible.']);
            return;
        }

        $model = new RapportBeneficeJourModel($db);
        Flight::render('rapports_benefice_jour', ['lignes' => $model->findRows()]);
    }
}