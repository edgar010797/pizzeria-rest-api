<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    /** @use HasFactory<\Database\Factories\OrdersFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'payment_type_id',
        'order_status_id',
        'delivery_type_id',
        'home',
        'apartment',
        'entrance',
        'floor',
        'street',
        'city',
        'name',
        'phone',
        'comment',
        'prepare_in_time',
    ];

    public function user()
    {
        return $this->belongsTo(Users::class, 'user_id', 'id');
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentTypes::class, 'payment_type_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(OrderStatuses::class, 'order_status_id', 'id');
    }

    public function deliveryType()
    {
        return $this->belongsTo(DeliveryTypes::class, 'delivery_type_id', 'id');
    }

    public function orderProducts()
    {
        return $this->hasMany(OrderProducts::class, 'order_id', 'id');
    }
}
