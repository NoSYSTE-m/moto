<?php
use App\Controllers\StatController;

use App\Middlewares\AuthMiddleware;

Flight::group('', function () {
        Flight::route('GET /',                      [EtudiantController::class, 'index']);
        Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
        Flight::route('POST /ajout', [EtudiantController::class, 'insertion']);
}, [new AuthMiddleware()]);

Flight::route('GET /list_moto_livreur',  [StatController::class, 'moto_livreur_jour']);
Flight::route('GET /benefice_moto',  [StatController::class, 'total_benefice_moto']);
Flight::route('GET /benefice_journalier',  [StatController::class, 'total_benefice_journalier']);
Flight::route('GET /tournees_rentables_jour',  [StatController::class, 'tournees_rentables_jour']);
Flight::route('GET /moto_dispo',  [StatController::class, 'moto_dispo']);



