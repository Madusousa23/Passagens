<?php

namespace App\Services;

use App\Models\Alert;
use App\Services\Flights\PriceQuote;
use Carbon\CarbonInterface;

/** Decide se um preço encontrado merece um e-mail. Sem I/O: fácil de testar. */
class AlertEvaluator
{
    public function shouldNotify(Alert $alert, PriceQuote $quote, ?CarbonInterface $now = null): bool
    {
        $now ??= now();

        // 1) Preço ainda acima do alvo + margem: não avisa.
        if ($quote->price > $alert->threshold()) {
            return false;
        }

        // 2) Primeira vez que entra na faixa: avisa.
        if ($alert->last_notified_at === null || $alert->last_notified_price === null) {
            return true;
        }

        // 3) Já avisou: só reavisa se o preço caiu de forma relevante...
        $minDrop = (float) config('flights.min_drop_percent', 3) / 100;
        if ($quote->price <= (float) $alert->last_notified_price * (1 - $minDrop)) {
            return true;
        }

        // 4) ...ou se passou tempo suficiente desde o último aviso.
        $hours = (int) config('flights.renotify_hours', 72);

        return $alert->last_notified_at->lte($now->copy()->subHours($hours));
    }
}
