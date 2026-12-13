<?php

namespace Tests\Unit;

use App\Models\Alert;
use App\Services\AlertEvaluator;
use App\Services\Flights\PriceQuote;
use Tests\TestCase;

class AlertEvaluatorTest extends TestCase
{
    private function alert(float $target = 1000, int $margin = 5): Alert
    {
        return new Alert(['target_price' => $target, 'margin_percent' => $margin]);
    }

    private function quote(float $price): PriceQuote
    {
        return new PriceQuote($price, 'BRL');
    }

    public function test_nao_avisa_acima_do_alvo_mais_margem(): void
    {
        $this->assertFalse((new AlertEvaluator)->shouldNotify($this->alert(), $this->quote(1051)));
    }

    public function test_avisa_dentro_da_margem_na_primeira_vez(): void
    {
        $this->assertTrue((new AlertEvaluator)->shouldNotify($this->alert(), $this->quote(1050)));
    }

    public function test_nao_reavisa_dentro_da_janela_sem_queda_relevante(): void
    {
        $alert = $this->alert();
        $alert->last_notified_price = 950;
        $alert->last_notified_at = now()->subHours(2);

        $this->assertFalse((new AlertEvaluator)->shouldNotify($alert, $this->quote(940)));
    }

    public function test_reavisa_se_o_preco_cair_bastante(): void
    {
        $alert = $this->alert();
        $alert->last_notified_price = 950;
        $alert->last_notified_at = now()->subHours(2);

        $this->assertTrue((new AlertEvaluator)->shouldNotify($alert, $this->quote(900)));
    }

    public function test_reavisa_depois_da_janela_de_tempo(): void
    {
        $alert = $this->alert();
        $alert->last_notified_price = 950;
        $alert->last_notified_at = now()->subHours(100);

        $this->assertTrue((new AlertEvaluator)->shouldNotify($alert, $this->quote(950)));
    }
}
