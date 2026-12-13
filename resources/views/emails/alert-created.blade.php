<p>Olá!</p>
<p>Seu alerta para <strong>{{ $alert->origin }} → {{ $alert->destination }}</strong>
(ida entre {{ $alert->date_from->format('d/m/Y') }} e {{ $alert->date_to->format('d/m/Y') }}),
com valor desejado de <strong>R$ {{ number_format((float) $alert->target_price, 2, ',', '.') }}</strong>, está ativo.</p>
<p>Acompanhe ou cancele quando quiser: <a href="{{ $url }}">{{ $url }}</a></p>
<p>Guarde este e-mail: o link acima é a sua chave de acesso ao alerta.</p>
