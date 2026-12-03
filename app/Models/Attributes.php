<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attributes extends Model
{
    /** @use HasFactory<\Database\Factories\AttributesFactory> */
    use HasFactory;

    protected $table = 'attributes';

    protected $fillable = [
        'attribute_group_id',
        'value',
    ];

    public function group()
    {
        return $this->belongsTo(AttributeGroups::class, 'attribute_group_id', 'id');
    }

    public function products()
    {
        return $this->belongsToMany(
            Products::class,
            'product_attributes',
            'attribute_id',
            'product_id'
        );
    }
}
