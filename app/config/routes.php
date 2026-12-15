<?php
use App\Controllers\TourneeController;

require_once __DIR__ . '/../models/TourneeModel.php';
require_once __DIR__ . '/../controllers/TourneeController.php';

Flight::route('GET /', function (): void {
    Flight::render('home');
});

Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'create']);
Flight::route('POST /tournees', [TourneeController::class, 'store']);