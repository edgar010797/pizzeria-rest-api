<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductAttributes extends Model
{
    /** @use HasFactory<\Database\Factories\ProductAttributesFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'product_attributes';

    protected $fillable = [
        'product_id',
        'variation_id',
        'attribute_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }

    public function attribute()
    {
        return $this->belongsTo(Attributes::class, 'attribute_id', 'id');
    }
}
