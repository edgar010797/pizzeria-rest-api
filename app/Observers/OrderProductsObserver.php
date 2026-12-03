<?php

namespace App\Observers;

use App\Models\OrderProducts;
use Illuminate\Support\Facades\Cache;

class OrderProductsObserver
{
    /**
     * Handle the OrderProducts "created" event.
     */
    public function created(OrderProducts $orderProducts): void
    {
        //
    }

    /**
     * Handle the OrderProducts "updated" event.
     */
    public function updated(OrderProducts $orderProducts): void
    {
        Cache::forget('orders.' . $orderProducts->order_id);
    }

    /**
     * Handle the OrderProducts "deleted" event.
     */
    public function deleted(OrderProducts $orderProducts): void
    {
        Cache::forget('orders.' . $orderProducts->order_id);
    }

    /**
     * Handle the OrderProducts "restored" event.
     */
    public function restored(OrderProducts $orderProducts): void
    {
        //
    }

    /**
     * Handle the OrderProducts "force deleted" event.
     */
    public function forceDeleted(OrderProducts $orderProducts): void
    {
        Cache::forget('orders.' . $orderProducts->order_id);
    }
}
