<?php

use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\MainController;
    use App\Http\Controllers\PolicyController;
    use Illuminate\Support\Facades\Route;

Route::get('/', MainController::class)->name('main');
Route::get('/policy', PolicyController::class)->name('policy');
Route::get('/apartment/{apartment}', ApartmentController::class)->name('apartment');
