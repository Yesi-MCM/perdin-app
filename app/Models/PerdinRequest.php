<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'origin_city_id',
    'destination_city_id',
    'start_date',
    'end_date',
    'duration_days',
    'purpose',
    'distance_km',
    'daily_allowance',
    'total_allowance',
    'status',
    'processed_by',
    'processed_at',
    'rejection_reason'
])]
class PerdinRequest extends Model
{
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'processed_at' => 'datetime',
        'distance_km' => 'float',
        'daily_allowance' => 'float',
        'total_allowance' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function originCity()
    {
        return $this->belongsTo(City::class, 'origin_city_id');
    }

    public function destinationCity()
    {
        return $this->belongsTo(City::class, 'destination_city_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
