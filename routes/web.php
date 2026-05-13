<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\EtudiantController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('filieres', FiliereController::class);
Route::resource('etudiants', EtudiantController::class);
