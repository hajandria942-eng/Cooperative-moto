<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/Database.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

try {
    Flight::set('db', Database::connect());
} catch (PDOException $exception) {
    Flight::set('db', null);
    Flight::set('db_error', $exception->getMessage());
}

require __DIR__ . '/../app/config/routes.php';

Flight::start();
