<?php

namespace App\Services\Flights;

use Carbon\CarbonInterface;

/**
 * Contrato da fonte de preços. Para trocar de API (Duffel, SerpApi, Ignav...),
 * basta criar outra classe que implemente isto e registrar em FlightsServiceProvider.
 */
interface FlightPriceProvider
{
    /**
     * Menor preço (somente ida) para a rota dentro do período.
     * Retorna null se não houver oferta; lança FlightProviderException em falha da API.
     */
    public function cheapest(
        string $origin,
        string $destination,
        CarbonInterface $from,
        CarbonInterface $to,
        string $currency = 'BRL',
    ): ?PriceQuote;
}
