<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDiscounts extends Model
{
    /** @use HasFactory<\Database\Factories\ProductDiscountsFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'product_discounts';

    protected $fillable = [
        'product_id',
        'discount_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }

    public function discount()
    {
        return $this->belongsTo(Discounts::class, 'discount_id', 'id');
    }

    public function active_discount()
    {
        return $this->belongsTo(Discounts::class, 'discount_id', 'id')
            ->where('published', true)
            ->where('date_start', '<=', now())
            ->where('date_end', '>=', now());
    }
}
