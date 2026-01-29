<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth.api.key')->group(function () {

    // Games
    Route::get('/games', [GameController::class, 'browse']);
    Route::post('/games', [GameController::class, 'create']);
    Route::get('/games/{game}', [GameController::class, 'read']);
    Route::put('/games/{game}', [GameController::class, 'update']);
    Route::delete('/games/{game}', [GameController::class, 'delete']);

    // Mods
    Route::prefix('/games/{game}')->group(function () {

        Route::get('/mods', [\App\Http\Controllers\ModController::class, 'browse']);
        Route::post('/mods', [\App\Http\Controllers\ModController::class, 'create']);

        Route::middleware('mod.belongs.to.game')->group(function () {
            Route::get('/mods/{mod}', [\App\Http\Controllers\ModController::class, 'read']);
            Route::put('/mods/{mod}', [\App\Http\Controllers\ModController::class, 'update']);
            Route::delete('/mods/{mod}', [\App\Http\Controllers\ModController::class, 'delete']);
        });
    });
});

// TODO: Return to this at the end and assess if it's required. 
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
