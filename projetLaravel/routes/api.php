<?php

use App\Http\Controllers\Api\LivreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/livres', [LivreController::class, 'index'])->name('api.livres.index');
Route::get('/livres/{livre}', [LivreController::class, 'show'])
    ->whereNumber('livre')
    ->name('api.livres.show');
Route::post('/livres', [LivreController::class, 'store'])
    ->middleware(['auth:sanctum', 'role:admin,bibliothecaire'])
    ->name('api.livres.store');
