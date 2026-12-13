<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlertRequest;
use App\Mail\AlertCreatedMail;
use App\Models\Alert;
use Illuminate\Support\Facades\Mail;

class AlertController extends Controller
{
    public function create()
    {
        return view('alerts.create');
    }

    public function store(StoreAlertRequest $request)
    {
        $data = $request->validated();

        $active = Alert::active()->where('email', $data['email'])->count();
        if ($active >= config('flights.max_active_alerts_per_email')) {
            return back()->withInput()->withErrors([
                'email' => 'Este e-mail já atingiu o limite de alertas ativos.',
            ]);
        }

        $alert = Alert::create([
            'email' => $data['email'],
            'origin' => $data['origin'],
            'destination' => $data['destination'],
            'date_from' => $data['date_from'],
            'date_to' => $data['date_to'],
            'target_price' => $data['target_price'],
            'currency' => config('flights.default_currency'),
        ]);

        Mail::to($alert->email)->send(new AlertCreatedMail($alert));

        return redirect()->route('alerts.show', $alert)
            ->with('status', 'Alerta criado! Enviamos o link de gerenciamento para o seu e-mail.');
    }

    public function show(Alert $alert)
    {
        $checks = $alert->priceChecks()->latest('checked_at')->limit(60)->get();

        return view('alerts.show', compact('alert', 'checks'));
    }

    public function cancel(Alert $alert)
    {
        $alert->update(['status' => 'cancelled']);

        return redirect()->route('alerts.show', $alert)->with('status', 'Alerta cancelado.');
    }
}
