<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributeGroups extends Model
{
    /** @use HasFactory<\Database\Factories\AttributeGroupsFactory> */
    use HasFactory;
    // use PaginationTrait;

    protected $table = 'attribute_groups';

    protected $fillable = [
        'name',
    ];

    public function attributes()
    {
        return $this->hasMany(Attributes::class, 'attribute_group_id', 'id');
    }
}
