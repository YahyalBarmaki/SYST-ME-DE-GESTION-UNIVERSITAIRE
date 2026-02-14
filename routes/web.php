<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('etudiants', EtudiantController::class)->except(['show']);
Route::resource('enseignants', EnseignantController::class)->except(['show']);