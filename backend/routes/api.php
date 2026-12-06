<?php

use App\Http\Controllers\CountryController;
use App\Http\Controllers\PassController;
use App\Http\Controllers\PriceController;
use Illuminate\Support\Facades\Route;

Route::apiResource("prices", PriceController::class)
->whereNumber("price")
->only("index", "show");
Route::apiResource("countries", CountryController::class)
->whereNumber("country")
->only("index", "show");
Route::apiResource("passes", PassController::class)
->whereNumber("pass")
->only("index", "show");