<?php

namespace App\Observers;

use App\Models\ProductImages;
use Illuminate\Support\Facades\Cache;

class ProductImagesObserver
{
    /**
     * Handle the ProductImages "created" event.
     */
    public function created(ProductImages $productImages): void
    {
        //
    }

    /**
     * Handle the ProductImages "updated" event.
     */
    public function updated(ProductImages $productImages): void
    {
        Cache::forget('products.' . $productImages->product_id);
    }

    /**
     * Handle the ProductImages "deleted" event.
     */
    public function deleted(ProductImages $productImages): void
    {
        Cache::forget('products.' . $productImages->product_id);
    }

    /**
     * Handle the ProductImages "restored" event.
     */
    public function restored(ProductImages $productImages): void
    {
        //
    }

    /**
     * Handle the ProductImages "force deleted" event.
     */
    public function forceDeleted(ProductImages $productImages): void
    {
        Cache::forget('products.' . $productImages->product_id);
    }
}
