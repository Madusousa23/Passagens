@extends('layouts.app')
@section('title', "Alerta {$alert->origin} → {$alert->destination}")
@section('content')
    @php($brl = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.'))

    <h1>{{ $alert->origin }} → {{ $alert->destination }}</h1>
    <p class="sub">
        Ida entre {{ $alert->date_from->format('d/m/Y') }} e {{ $alert->date_to->format('d/m/Y') }}
        · Status: <strong>{{ ['active' => 'ativo', 'cancelled' => 'cancelado', 'expired' => 'expirado'][$alert->status] ?? $alert->status }}</strong>
    </p>

    <div class="card">
        <div class="row">
            <div><div class="hint">Seu alvo</div><div class="big">{{ $brl($alert->target_price) }}</div></div>
            <div><div class="hint">Último preço</div><div class="big">{{ $alert->last_price ? $brl($alert->last_price) : '—' }}</div></div>
        </div>
        <p class="hint">
            Menor já visto: {{ $alert->lowest_price ? $brl($alert->lowest_price) : '—' }}
            · Última checagem: {{ $alert->last_checked_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') ?? 'ainda não verificado' }}
        </p>
    </div>

    <div class="card">
        <strong>Histórico de preços</strong>
        @if ($checks->isEmpty())
            <p class="hint">Ainda não há checagens. A primeira acontece no próximo ciclo automático.</p>
        @else
            <div class="scroll">
                <table>
                    <thead><tr><th>Checado em</th><th>Preço</th><th>Saída</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($checks as $c)
                        <tr>
                            <td>{{ $c->checked_at->format('d/m H:i') }}</td>
                            <td>{{ $brl($c->price) }}</td>
                            <td>{{ $c->departure_date?->format('d/m/Y') ?? '—' }}</td>
                            <td>@if ($c->link)<a href="{{ $c->link }}" rel="noopener nofollow" target="_blank">ver oferta</a>@endif</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($alert->status === 'active')
        <form method="POST" action="{{ route('alerts.cancel', $alert) }}">
            @csrf
            <button class="danger" type="submit">Cancelar alerta</button>
        </form>
    @endif
    <p><a href="{{ route('alerts.create') }}">Criar outro alerta</a></p>
@endsection
