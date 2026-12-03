<?php

namespace App\Observers;

use App\Models\Orders;
use Illuminate\Support\Facades\Cache;

class OrdersObserver
{
    /**
     * Handle the Orders "created" event.
     */
    public function created(Orders $orders): void
    {
        //
    }

    /**
     * Handle the Orders "updated" event.
     */
    public function updated(Orders $orders): void
    {
        Cache::forget('orders.' . $orders->id);
    }

    /**
     * Handle the Orders "deleted" event.
     */
    public function deleted(Orders $orders): void
    {
        Cache::forget('orders.' . $orders->id);
    }

    /**
     * Handle the Orders "restored" event.
     */
    public function restored(Orders $orders): void
    {
        //
    }

    /**
     * Handle the Orders "force deleted" event.
     */
    public function forceDeleted(Orders $orders): void
    {
        Cache::forget('orders.' . $orders->id);
    }
}
