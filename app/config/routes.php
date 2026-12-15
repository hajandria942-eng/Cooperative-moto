<?php
use App\Controllers\TourneeController;
use App\Controllers\RapportBeneficeJourController;
use App\Controllers\RapportBeneficeMotoController;
use App\Controllers\RapportJourController;
use App\Controllers\RapportRentablesController;
use App\Controllers\PanneController;
use App\Controllers\SalaireController;

require_once __DIR__ . '/../models/TourneeModel.php';
require_once __DIR__ . '/../models/RapportJourModel.php';
require_once __DIR__ . '/../models/RapportBeneficeMotoModel.php';
require_once __DIR__ . '/../models/RapportBeneficeJourModel.php';
require_once __DIR__ . '/../models/RapportRentablesModel.php';
require_once __DIR__ . '/../models/PanneModel.php';
require_once __DIR__ . '/../models/VersementMinimumModel.php';
require_once __DIR__ . '/../models/ParametreSalaireModel.php';
require_once __DIR__ . '/../models/SalaireJournalierModel.php';
require_once __DIR__ . '/../controllers/TourneeController.php';
require_once __DIR__ . '/../controllers/RapportJourController.php';
require_once __DIR__ . '/../controllers/RapportBeneficeMotoController.php';
require_once __DIR__ . '/../controllers/RapportBeneficeJourController.php';
require_once __DIR__ . '/../controllers/RapportRentablesController.php';
require_once __DIR__ . '/../controllers/PanneController.php';
require_once __DIR__ . '/../controllers/SalaireController.php';

Flight::route('GET /', function (): void {
    Flight::render('home');
});

Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'create']);
Flight::route('POST /tournees', [TourneeController::class, 'store']);
Flight::route('GET /pannes/nouvelle', [PanneController::class, 'create']);
Flight::route('POST /pannes', [PanneController::class, 'store']);
Flight::route('GET /motos/disponibles', [PanneController::class, 'available']);
Flight::route('GET /rapports/taux-pannes', [PanneController::class, 'monthlyRates']);
Flight::route('GET /versements-minimums', [SalaireController::class, 'minimums']);
Flight::route('POST /versements-minimums', [SalaireController::class, 'saveMinimum']);
Flight::route('GET /parametres-salaires', [SalaireController::class, 'parameters']);
Flight::route('POST /parametres-salaires', [SalaireController::class, 'saveParameters']);
Flight::route('GET /salaires', [SalaireController::class, 'daily']);
Flight::route('POST /salaires/calculer', [SalaireController::class, 'calculateDaily']);
Flight::route('GET /rapports/jour', [RapportJourController::class, 'index']);
Flight::route('GET /rapports/benefice-moto', [RapportBeneficeMotoController::class, 'index']);
Flight::route('GET /rapports/benefice-jour', [RapportBeneficeJourController::class, 'index']);
Flight::route('GET /rapports/rentables', [RapportRentablesController::class, 'index']);