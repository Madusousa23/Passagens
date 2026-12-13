<p>Boa notícia! O preço chegou perto do que você queria pagar.</p>
<p>
    <strong>{{ $alert->origin }} → {{ $alert->destination }}</strong><br>
    Menor preço agora: <strong>R$ {{ number_format($quote->price, 2, ',', '.') }}</strong><br>
    Seu alvo: R$ {{ number_format((float) $alert->target_price, 2, ',', '.') }}<br>
    @if ($quote->departureDate) Saída: {{ $quote->departureDate->format('d/m/Y') }}<br> @endif
</p>
@if ($quote->link)
    <p><a href="{{ $quote->link }}">Ver oferta</a> (preços mudam rápido e podem não estar mais disponíveis)</p>
@endif
<p>Gerenciar alerta: <a href="{{ $url }}">{{ $url }}</a></p>
