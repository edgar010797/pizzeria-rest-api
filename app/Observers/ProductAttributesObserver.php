<?php

namespace App\Observers;

use App\Models\ProductAttributes;
use Illuminate\Support\Facades\Cache;

class ProductAttributesObserver
{
    /**
     * Handle the ProductAttributes "created" event.
     */
    public function created(ProductAttributes $productAttributes): void
    {
        //
    }

    /**
     * Handle the ProductAttributes "updated" event.
     */
    public function updated(ProductAttributes $productAttributes): void
    {
        Cache::forget('products.' . $productAttributes->product_id);
    }

    /**
     * Handle the ProductAttributes "deleted" event.
     */
    public function deleted(ProductAttributes $productAttributes): void
    {
        Cache::forget('products.' . $productAttributes->product_id);
    }

    /**
     * Handle the ProductAttributes "restored" event.
     */
    public function restored(ProductAttributes $productAttributes): void
    {
        //
    }

    /**
     * Handle the ProductAttributes "force deleted" event.
     */
    public function forceDeleted(ProductAttributes $productAttributes): void
    {
        Cache::forget('products.' . $productAttributes->product_id);
    }
}
