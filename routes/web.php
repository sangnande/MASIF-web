<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SertifikatSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/sertifikats/search', SertifikatSearchController::class)
    ->middleware('throttle:30,1')
    ->name('sertifikats.search');

Route::get('/', HomeController::class)->name('home');
