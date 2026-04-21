<?php
use App\Http\Controllers\Api\RealEstateController;

Route::apiResource(
    'real-estates',
    RealEstateController::class
);