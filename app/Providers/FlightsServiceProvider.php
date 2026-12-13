<?php

namespace App\Providers;

use App\Services\Flights\FakeProvider;
use App\Services\Flights\FlightPriceProvider;
use App\Services\Flights\TravelpayoutsProvider;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class FlightsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FlightPriceProvider::class, fn () => match (config('flights.provider')) {
            'travelpayouts' => new TravelpayoutsProvider(),
            default => new FakeProvider(),
        });
    }

    public function boot(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('flights:check')->everyFourHours()->withoutOverlapping();
        });
    }
}
