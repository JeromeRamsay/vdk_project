<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;


    protected $fillable = [
        'make',
        'model',
        'year',
        'price',
        'mileage',
        'color',
        'transmission',
        'fuel_type',
        'description',
        'image',
        'vin',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
        'mileage' => 'integer',
    ];
}
