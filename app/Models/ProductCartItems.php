<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCartItems extends Model
{
    /** @use HasFactory<\Database\Factories\OrderProductsFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'product_cart_items';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];
}
