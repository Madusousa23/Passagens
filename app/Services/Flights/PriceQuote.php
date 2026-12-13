<?php

namespace App\Services\Flights;

use Carbon\CarbonInterface;

final class PriceQuote
{
    public function __construct(
        public readonly float $price,
        public readonly string $currency,
        public readonly ?CarbonInterface $departureDate = null,
        public readonly ?string $link = null,
    ) {
    }
}
