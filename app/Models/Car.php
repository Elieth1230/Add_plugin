<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'year',
        'price',
        'description',
        'image',
        'color',
        'mileage',
        'fuel_type',
        'transmission',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'year' => 'integer',
        'mileage' => 'integer'
    ];
}
