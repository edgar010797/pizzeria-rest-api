<?php

namespace App\Models;


use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Discounts extends Model
{
	/** @use HasFactory<\Database\Factories\ProductDiscountsFactory> */
	use HasFactory, SoftDeletes;

	protected $table = 'discounts';

	protected $fillable = [
		'discount_amount',
		'discount_percentage',
		'published',
		'date_start',
		'date_end',
	];
}
