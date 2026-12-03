<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Products extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'name',
        'pagetitle',
        'description',
        'price',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'published',
    ];

    protected function formattedVariations(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->relationLoaded('variations')) {
                    return [];
                }

                return $this->variations
                    ->groupBy('variation_id')
                    ->map(fn($group, $id) => [
                        'variation_id' => (int)$id + 1,
                        'attributes' => $group
                            ->filter(fn($v) => $v->relationLoaded('attribute') && $v->attribute)
                            ->map(fn($v) => [
                                'value' => $v->attribute->value,
                                'group' => $v->attribute->relationLoaded('group')
                                    ? $v->attribute->group->name
                                    : null,
                            ])
                            ->values()
                            ->toArray(),
                    ])
                    ->values()
                    ->toArray();
            }
        );
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }

    public function images()
    {
        return $this->hasOne(ProductImages::class, 'product_id', 'id');
    }

    public function discounts()
    {
        return $this->hasManyThrough(Discounts::class, ProductDiscounts::class, 'product_id', 'id', 'id', 'discount_id');
    }

    public function active_discounts()
    {
        return $this->hasManyThrough(
            Discounts::class,
            ProductDiscounts::class,
            'product_id',
            'id',
            'id',
            'discount_id'
        )->where('published', true)
            ->where('date_start', '<=', now())
            ->where('date_end', '>=', now());
    }

    public function orderItems()
    {
        return $this->hasMany(OrderProducts::class, 'product_id', 'id');
    }

    public function variations()
    {
        return $this->hasMany(ProductAttributes::class, 'product_id', 'id');
    }
}
