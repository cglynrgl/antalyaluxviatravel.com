<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ExchangeRateService;
use Illuminate\Http\JsonResponse;

class ExchangeRateController extends Controller
{
    public function show(ExchangeRateService $exchangeRateService): JsonResponse
    {
        return response()->json($exchangeRateService->getRates());
    }
}
