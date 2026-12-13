<?php

namespace App\Console\Commands;

use App\Mail\PriceAlertMail;
use App\Models\Alert;
use App\Models\PriceCheck;
use App\Services\AlertEvaluator;
use App\Services\Flights\FlightPriceProvider;
use App\Services\Flights\FlightProviderException;
use App\Services\Flights\PriceQuote;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CheckPrices extends Command
{
    protected $signature = 'flights:check {--alert= : ID de um alerta específico}';

    protected $description = 'Consulta os preços dos alertas ativos e envia e-mails quando atingirem o alvo';

    public function handle(FlightPriceProvider $provider, AlertEvaluator $evaluator): int
    {
        Alert::where('status', 'active')->whereDate('date_to', '<', today())->update(['status' => 'expired']);

        $alerts = Alert::active()
            ->when($this->option('alert'), fn ($q, $id) => $q->whereKey($id))
            ->get();

        // Alertas com a mesma rota/período compartilham UMA consulta à API.
        $groups = $alerts->groupBy(fn (Alert $a) => implode('|', [
            $a->origin, $a->destination, $a->date_from->toDateString(),
            $a->date_to->toDateString(), $a->currency,
        ]));

        $this->info("{$alerts->count()} alerta(s) ativo(s) em {$groups->count()} consulta(s).");

        foreach ($groups as $group) {
            /** @var Alert $first */
            $first = $group->first();

            try {
                $quote = $provider->cheapest(
                    $first->origin, $first->destination,
                    $first->date_from, $first->date_to, $first->currency,
                );
            } catch (FlightProviderException $e) {
                Log::warning('Falha ao consultar preços', ['erro' => $e->getMessage()]);
                $this->warn("{$first->origin}-{$first->destination}: {$e->getMessage()}");
                continue;
            }

            foreach ($group as $alert) {
                $this->process($alert, $quote, $evaluator);
            }
        }

        return self::SUCCESS;
    }

    private function process(Alert $alert, ?PriceQuote $quote, AlertEvaluator $evaluator): void
    {
        if ($quote === null) {
            $alert->update(['last_checked_at' => now()]);

            return;
        }

        PriceCheck::create([
            'alert_id' => $alert->id,
            'price' => $quote->price,
            'currency' => $quote->currency,
            'departure_date' => $quote->departureDate?->toDateString(),
            'link' => $quote->link,
            'checked_at' => now(),
        ]);

        $notify = $evaluator->shouldNotify($alert, $quote);

        $alert->last_price = $quote->price;
        $alert->lowest_price = $alert->lowest_price === null
            ? $quote->price
            : min((float) $alert->lowest_price, $quote->price);
        $alert->last_checked_at = now();

        if ($notify) {
            try {
                Mail::to($alert->email)->send(new PriceAlertMail($alert, $quote));
                $alert->last_notified_price = $quote->price;
                $alert->last_notified_at = now();
                $this->line("  Aviso enviado: {$alert->email} ({$alert->origin}-{$alert->destination} por {$quote->price})");
            } catch (Throwable $e) {
                Log::error('Falha ao enviar e-mail de alerta', ['alert' => $alert->id, 'erro' => $e->getMessage()]);
            }
        }

        $alert->save();
    }
}
