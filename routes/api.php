<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\RealEstateController;

Route::apiResource(
    'real-estates',
    RealEstateController::class
);