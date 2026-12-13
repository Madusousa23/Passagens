<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceCheck extends Model
{
    public $timestamps = false;

    protected $fillable = ['alert_id', 'price', 'currency', 'departure_date', 'link', 'checked_at'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'departure_date' => 'date',
            'checked_at' => 'datetime',
        ];
    }

    public function alert(): BelongsTo
    {
        return $this->belongsTo(Alert::class);
    }
}
