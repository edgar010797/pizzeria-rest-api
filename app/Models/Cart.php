<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\WithCurrentUser;

class Cart extends Model
{
	/** @use HasFactory<\Database\Factories\AttributeGroupsFactory> */
	use HasFactory;
	use WithCurrentUser;
	// use PaginationTrait;

	protected $table = 'product_cart_items';

	protected $fillable = [
		'user_id',
		'product_id',
		'variation_id',
		'quantity',
	];

	public function product()
	{
		return $this->hasOne(Products::class, 'id', 'product_id');
	}
}
