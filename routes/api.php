<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\CarController;

// lásd pl.: https://szit.hu/doku.php?id=oktatas:web:laravel:laravel_utvonalak_vegpontok

// Autók listázása
Route::get('/cars', [CarController::class, 'index']);

// Autó lekérdezése név alapján
Route::get('/cars/name/{name}', [CarController::class, 'show']);
// /cars/name/{name} útvonal ... hogy a név szerinti keresés ne 
// keveredjen az azonosító szerinti módosítással és törléssel.

// Új autó létrehozása
Route::post('/cars', [CarController::class, 'create']);

// Autó módosítása azonosító alapján
Route::put('/cars/{id}', [CarController::class, 'update']);

// Autó törlése azonosító alapján
Route::delete('/cars/{id}', [CarController::class, 'destroy']);

// types és colors táblák felvitele
Route::post('/types', [CarController::class, 'storeType']);
Route::post('/colors', [CarController::class, 'storeColor']);
