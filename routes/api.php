<?php

    use App\Http\Controllers\ResidentialComplexApiController;
    use App\Http\Controllers\SortFieldsController;
    use App\Http\Middleware\ResidentialComplexRequiredParams;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::middleware([ResidentialComplexRequiredParams::class])->group(function() {
        Route::get('/residential_complex.get', [
            ResidentialComplexApiController::class, 'get'
        ]);
        Route::get('/residential_complex.building.items.get', [
            ResidentialComplexApiController::class, 'getBuildings'
        ]);
        Route::get('/residential_complex.apartment.items.get', [
            ResidentialComplexApiController::class, 'getApartments'
        ]);
    });

    Route::post('/fields/sort', [SortFieldsController::class, 'saveOrder']);
