<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Alert extends Model
{
    protected $fillable = [
        'email', 'origin', 'destination', 'date_from', 'date_to',
        'target_price', 'margin_percent', 'currency',
    ];

    protected $attributes = [
        'status' => 'active',
        'margin_percent' => 5,
        'currency' => 'BRL',
    ];

    protected function casts(): array
    {
        return [
            'date_from' => 'date',
            'date_to' => 'date',
            'target_price' => 'decimal:2',
            'last_price' => 'decimal:2',
            'lowest_price' => 'decimal:2',
            'last_notified_price' => 'decimal:2',
            'last_checked_at' => 'datetime',
            'last_notified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Alert $alert) {
            $alert->token ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function priceChecks(): HasMany
    {
        return $this->hasMany(PriceCheck::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')->whereDate('date_to', '>=', today());
    }

    /** Preço máximo que dispara o aviso: alvo + margem de tolerância. */
    public function threshold(): float
    {
        return (float) $this->target_price * (1 + $this->margin_percent / 100);
    }
}
