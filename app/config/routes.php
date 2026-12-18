<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Controllers\ReservationController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Cantine (examen S3)
Flight::route('GET /',                [ReservationController::class, 'index']);
Flight::route('POST /reserver',       [ReservationController::class, 'reserver']);
Flight::route('POST /annuler/@id',    [ReservationController::class, 'annuler']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /etudiants',             [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
}, [new AuthMiddleware()]);
