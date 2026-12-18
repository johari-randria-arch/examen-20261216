<?php
use App\Controllers\AuthController;
use App\Controllers\InterventionController;
use App\Controllers\ListeController;
use App\Controllers\SalaireController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', function () {
        Flight::redirect('/liste');
    });

    // Page 1 : saisie d'une intervention
    Flight::route('GET /intervention/nouvelle', [InterventionController::class, 'form']);
    Flight::route('POST /intervention',         [InterventionController::class, 'store']);

    // Page 2 : liste par jour (filtre : /liste?date=2026-12-08)
    Flight::route('GET /liste', [ListeController::class, 'index']);

    // Page 3 : salaires et pourcentages
    Flight::route('GET /salaires',        [SalaireController::class, 'index']);
    Flight::route('POST /salaires/taux',  [SalaireController::class, 'changerTaux']);
}, [new AuthMiddleware()]);
