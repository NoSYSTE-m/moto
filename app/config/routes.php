<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Controllers\StatController;

use App\Middlewares\AuthMiddleware;
use App\Models\EtudiantModel;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);
Flight::route('GET /etudiant/S', function () {
    Flight::render('ajout');
    });
    
    // Protégées (connexion requise)
    
Flight::group('', function () {
        Flight::route('GET /',                      [EtudiantController::class, 'index']);
        Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
        Flight::route('POST /ajout', [EtudiantController::class, 'insertion']);

}, [new AuthMiddleware()]);

Flight::route('GET /list',  [StatController::class, 'moto_livreur_jour']);

