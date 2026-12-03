<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryTypes extends Model
{
    /** @use HasFactory<\Database\Factories\DeliveryTypesFactory> */
    use HasFactory;

    protected $table = 'delivery_types';

    protected $fillable = [
        'name',
        'description',
        'price',
    ];
}
