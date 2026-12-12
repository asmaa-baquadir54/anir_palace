<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TypeChambreController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ReciptionnisteController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SejourController;
use App\Http\Controllers\ServiceSupplementaireController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResources(['chambres' => ChambreController::class,
                    'typeChambres' => TypeChambreController::class,
                    'clients' => ClientController::class,
                    'managers' => ManagerController::class,
                    'reciptionnistes' => ReciptionnisteController::class,
                    'reservations' => ReservationController::class,
                    'paiements' => PaiementController::class,
                    'factures' => FactureController::class,
                    'users' => UserController::class,
                    'sejours' => SejourController::class,
                    'serviceSupplementaires' => ServiceSupplementaireController::class,
]);