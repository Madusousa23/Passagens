<?php

namespace App\Services\Flights;

use Carbon\CarbonInterface;

/** Preços simulados, estáveis dentro da mesma hora. Só para desenvolvimento/testes. */
class FakeProvider implements FlightPriceProvider
{
    public function cheapest(
        string $origin,
        string $destination,
        CarbonInterface $from,
        CarbonInterface $to,
        string $currency = 'BRL',
    ): ?PriceQuote {
        mt_srand(crc32($origin . $destination . $from->toDateString() . now()->format('YmdH')));

        $price = mt_rand(40000, 300000) / 100;
        $days = max(0, (int) $from->diffInDays($to));
        $departure = $from->copy()->addDays(mt_rand(0, $days));

        mt_srand(); // restaura a semente aleatória

        return new PriceQuote($price, $currency, $departure, null);
    }
}
