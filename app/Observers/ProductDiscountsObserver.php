<?php

namespace App\Observers;

use App\Models\ProductDiscounts;
use Illuminate\Support\Facades\Cache;

class ProductDiscountsObserver
{
    /**
     * Handle the ProductDiscounts "created" event.
     */
    public function created(ProductDiscounts $productDiscounts): void
    {
        //
    }

    /**
     * Handle the ProductDiscounts "updated" event.
     */
    public function updated(ProductDiscounts $productDiscounts): void
    {
        Cache::forget('products.' . $productDiscounts->product_id);
    }

    /**
     * Handle the ProductDiscounts "deleted" event.
     */
    public function deleted(ProductDiscounts $productDiscounts): void
    {
        Cache::forget('products.' . $productDiscounts->product_id);
    }

    /**
     * Handle the ProductDiscounts "restored" event.
     */
    public function restored(ProductDiscounts $productDiscounts): void
    {
        //
    }

    /**
     * Handle the ProductDiscounts "force deleted" event.
     */
    public function forceDeleted(ProductDiscounts $productDiscounts): void
    {
        Cache::forget('products.' . $productDiscounts->product_id);
    }
}
