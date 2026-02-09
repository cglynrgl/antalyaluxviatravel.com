<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ExchangeRateService;
use Illuminate\Console\Command;

class UpdateExchangeRates extends Command
{
    protected $signature = 'exchange-rates:update';

    protected $description = 'Fetch and cache latest exchange rates.';

    public function handle(ExchangeRateService $exchangeRateService): int
    {
        $rates = $exchangeRateService->refreshRates();

        $this->info(sprintf(
            'Exchange rates updated (%s). EUR/TRY: %s, GBP/TRY: %s',
            $rates['source'] ?? 'unknown',
            $rates['eur_try'] ?? 'n/a',
            $rates['gbp_try'] ?? 'n/a'
        ));

        return self::SUCCESS;
    }
}
