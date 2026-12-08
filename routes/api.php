<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\TypeChambreController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\DashboardController;


// PUBLIC ROUTES


Route::get('/chambres', [ChambreController::class, 'index']);
Route::get('/chambres/{chambre}', [ChambreController::class, 'show']);
Route::get('/chambres-disponibles', [ChambreController::class, 'disponibles']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// AUTHENTICATED ROUTES

Route::middleware('auth:sanctum')->group(function () { //Group means all the routes inside it have same rule which is auth:sanctum being logged in

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);


    // CLIENT ROUTES

    Route::prefix('client')->middleware('role:client')->group(function () {

        Route::post('/reservations', [ReservationController::class, 'store']);
        Route::get('/mes-reservations', [ReservationController::class, 'myReservations']);
        Route::get('/mes-reservations/{reservation}', [ReservationController::class, 'showMyReservation']);
        Route::patch('/mes-reservations/{reservation}/annuler', [ReservationController::class, 'cancel']);

        Route::post('/avis', [AvisController::class, 'store']);
        Route::get('/mes-avis', [AvisController::class, 'myReviews']);

    });


    // RECEPTIONNISTE ROUTES

    Route::prefix('receptionniste')->middleware('role:receptionniste')->group(function () {

        Route::get('/reservations', [ReservationController::class, 'index']);
        Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
        Route::post('/reservations', [ReservationController::class, 'storeForClient']);
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus']);

        Route::get('/clients', [ClientController::class, 'index']);
        Route::get('/clients/{client}', [ClientController::class, 'show']);

    });


    // ADMIN ROUTES

    Route::prefix('admin')->middleware('role:admin')->group(function () { //Prefix is to set alway word admin before any route 'admin/chambres, admin/reservations...' so it doesnt conflict with other routes that have same name

        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::apiResource('/chambres', ChambreController::class);
        Route::apiResource('/reservations', ReservationController::class);
        Route::apiResource('/utilisateurs', UtilisateurController::class);
        Route::apiResource('/type-chambres', TypeChambreController::class);
        Route::apiResource('/equipements', EquipementController::class);
        Route::apiResource('/avis', AvisController::class);

    });

});
