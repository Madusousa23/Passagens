<?php

namespace App\Services\Flights;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Http;

/**
 * Travelpayouts Data API (preços em cache, vindos de buscas recentes de usuários).
 * ATENÇÃO: confira endpoint, parâmetros e limites na documentação oficial antes
 * de ir para produção — não foi testado contra a API real.
 */
class TravelpayoutsProvider implements FlightPriceProvider
{
    public function cheapest(
        string $origin,
        string $destination,
        CarbonInterface $from,
        CarbonInterface $to,
        string $currency = 'BRL',
    ): ?PriceQuote {
        $token = config('flights.travelpayouts.token');
        if (! $token) {
            throw new FlightProviderException('TRAVELPAYOUTS_TOKEN não configurado.');
        }

        $rangeStart = Carbon::instance($from)->startOfDay();
        $rangeEnd = Carbon::instance($to)->endOfDay();

        $best = null;
        $cursor = $rangeStart->copy()->startOfMonth();

        // A API aceita mês (YYYY-MM): uma chamada por mês do período.
        while ($cursor->lte($rangeEnd)) {
            $response = Http::baseUrl(config('flights.travelpayouts.base_url'))
                ->withHeaders(['X-Access-Token' => $token])
                ->timeout(15)
                ->retry(2, 500, throw: false)
                ->get('/aviasales/v3/prices_for_dates', [
                    'origin' => $origin,
                    'destination' => $destination,
                    'departure_at' => $cursor->format('Y-m'),
                    'currency' => strtolower($currency),
                    'one_way' => 'true',
                    'sorting' => 'price',
                    'unique' => 'false',
                    'limit' => 30,
                ]);

            if ($response->failed()) {
                throw new FlightProviderException(
                    "Travelpayouts retornou HTTP {$response->status()} para {$origin}-{$destination}."
                );
            }

            foreach ($response->json('data', []) as $offer) {
                if (! isset($offer['price'], $offer['departure_at'])) {
                    continue;
                }

                $departure = Carbon::parse($offer['departure_at']);
                if ($departure->lt($rangeStart) || $departure->gt($rangeEnd)) {
                    continue;
                }

                $price = (float) $offer['price'];
                if ($best === null || $price < $best->price) {
                    $link = $offer['link'] ?? null;
                    if ($link && str_starts_with($link, '/')) {
                        $link = 'https://www.aviasales.com' . $link;
                    }
                    $best = new PriceQuote($price, $currency, $departure, $link);
                }
            }

            $cursor->addMonthNoOverflow();
        }

        return $best;
    }
}
