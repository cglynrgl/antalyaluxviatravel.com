<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Price;
use App\Services\ExchangeRateService;
use Illuminate\View\View;

class PriceController extends Controller
{
    public function index(ExchangeRateService $exchangeRateService): View
    {
        $prices = Price::query()->orderBy('title')->get();
        $rates = $exchangeRateService->getRates();

        return view('prices.index', [
            'prices' => $prices,
            'rates' => $rates,
        ]);
    }
}
