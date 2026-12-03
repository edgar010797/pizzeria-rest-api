<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProducts extends Model
{
    /** @use HasFactory<\Database\Factories\OrderProductsFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'order_products';

    protected $fillable = [
        'order_id',
        'name',
        'category',
        'description',
        'attributes_description',
        'quantity',
        'price',
        'discount_amount',
        'discount_percentage',
    ];

    public function order()
    {
        return $this->hasOne(Orders::class, 'id', 'order_id');
    }
}
