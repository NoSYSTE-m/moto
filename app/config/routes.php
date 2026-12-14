<?php
use App\Controllers\StatController;
use App\Controllers\PanneController;

use App\Middlewares\AuthMiddleware;

Flight::group('', function () {
}, [new AuthMiddleware()]);

Flight::route('GET /list_moto_livreur',  [StatController::class, 'moto_livreur_jour']);
Flight::route('GET /benefice_moto',  [StatController::class, 'total_benefice_moto']);
Flight::route('GET /benefice_journalier',  [StatController::class, 'total_benefice_journalier']);
Flight::route('GET /tournees_rentables_jour',  [StatController::class, 'tournees_rentables_jour']);
Flight::route('GET /moto_dispo',  [StatController::class, 'moto_dispo']);
Flight::route('POST /moto_dispo',  [StatController::class, 'moto_dispo']);
Flight::route('GET /salaire_journalier_livreur',  [StatController::class, 'salaire_journalier_livreur']);

Flight::route('GET /panne',  [PanneController::class, 'get_allMoto']);
Flight::route('POST /panne',  [PanneController::class, 'ajout_panne']);






