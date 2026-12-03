<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTypes extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentTypesFactory> */
    use HasFactory;

    protected $table = 'payment_types';

    protected $fillable = [
        'name',
        'description',
    ];
}
