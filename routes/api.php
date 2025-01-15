<?php

    use App\Http\Controllers\BuildingController;
    use App\Http\Controllers\ResidentialComplexController;
    use App\Http\Middleware\BuildingRequiredParams;
    use App\Http\Middleware\ResidentialComplexRequiredParams;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::middleware([ResidentialComplexRequiredParams::class])->group(function() {
        Route::get('/residential_complex.get', [
            ResidentialComplexController::class, 'get'
        ]);
        Route::get('/residential_complex.building.items.get', [
            ResidentialComplexController::class, 'getBuildings'
        ]);
        Route::get('/residential_complex.apartment.items.get', [
            ResidentialComplexController::class, 'getApartments'
        ]);
    });

    Route::middleware([BuildingRequiredParams::class])->group(function() {
        Route::get('/building.apartment.items.get', [
            BuildingController::class, 'getApartments'
        ]);
    });
