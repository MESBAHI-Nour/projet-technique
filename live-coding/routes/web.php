<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\sommeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}',[sommeController::class,"additionDeuxNombre"]);
