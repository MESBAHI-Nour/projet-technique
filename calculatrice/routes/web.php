<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SommeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme', [SommeController::class, 'index'])
    ->name('somme.form');

Route::post('/somme', [SommeController::class, 'calculer'])
    ->name('somme.calculer');