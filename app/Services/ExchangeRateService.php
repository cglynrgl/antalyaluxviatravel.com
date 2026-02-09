<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExchangeRateService
{
    public const CACHE_KEY = 'exchange_rates.v1';

    public function getRates(): array
    {
        return Cache::remember(self::CACHE_KEY, config('exchange_rates.cache_ttl_seconds'), function () {
            return $this->fetchRates();
        });
    }

    public function refreshRates(): array
    {
        $rates = $this->fetchRates();
        Cache::put(self::CACHE_KEY, $rates, config('exchange_rates.cache_ttl_seconds'));

        return $rates;
    }

    private function fetchRates(): array
    {
        $apiUrl = config('exchange_rates.api_url');
        $fallback = config('exchange_rates.fallback');

        try {
            $response = Http::timeout(5)->get($apiUrl, [
                'base' => 'TRY',
                'symbols' => 'EUR,GBP',
            ]);

            if ($response->successful()) {
                $payload = $response->json();
                $rates = $payload['rates'] ?? [];

                if (isset($rates['EUR'], $rates['GBP']) && $rates['EUR'] > 0 && $rates['GBP'] > 0) {
                    return [
                        'eur_try' => (float) (1 / $rates['EUR']),
                        'gbp_try' => (float) (1 / $rates['GBP']),
                        'source' => 'api',
                        'fetched_at' => now()->toIso8601String(),
                    ];
                }
            }

            Log::warning('Exchange rate API returned unexpected payload.', [
                'payload' => $payload ?? null,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Exchange rate API request failed.', [
                'error' => $exception->getMessage(),
            ]);
        }

        return [
            'eur_try' => (float) $fallback['eur_try'],
            'gbp_try' => (float) $fallback['gbp_try'],
            'source' => 'manual',
            'fetched_at' => now()->toIso8601String(),
        ];
    }
}
