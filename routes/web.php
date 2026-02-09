<?php

declare(strict_types=1);

use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\PriceController;
use Illuminate\Support\Facades\Route;

Route::get('/prices', [PriceController::class, 'index']);
Route::get('/exchange-rates', [ExchangeRateController::class, 'show']);
