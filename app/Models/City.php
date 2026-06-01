<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'latitude', 'longitude', 'province', 'island', 'is_foreign'])]
class City extends Model
{
    protected $casts = [
        'is_foreign' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function originRequests()
    {
        return $this->hasMany(PerdinRequest::class, 'origin_city_id');
    }

    public function destinationRequests()
    {
        return $this->hasMany(PerdinRequest::class, 'destination_city_id');
    }
}
