<?php

use App\Http\Controllers\ApartmentApiController;
use App\Http\Controllers\DomoplanerFeedApiController;
use App\Http\Controllers\FeedGenerationController;
use App\Http\Controllers\SortFieldsController;
use Illuminate\Support\Facades\Route;

    Route::get('/apartment.items.get', [
        ApartmentApiController::class, 'getApartments'
    ]);

    Route::get('/domoplaner.feed.get',  DomoplanerFeedApiController::class);

    Route::post('/fields/sort', [SortFieldsController::class, 'saveOrder']);

    Route::get('/feed-generation-status', FeedGenerationController::class);
