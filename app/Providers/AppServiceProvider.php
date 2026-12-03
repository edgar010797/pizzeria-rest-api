<?php

namespace App\Providers;

use App\Models\Orders;
use App\Models\Products;
use App\Models\Categories;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Services\CartService;
use App\Services\OrdersService;
use App\Observers\OrdersObserver;
use App\Services\ProductsService;
use App\Services\DiscountsService;
use App\Observers\ProductsObserver;
use App\Services\AttributesService;
use App\Services\CategoriesService;
use App\Observers\CategoriesObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use \Illuminate\Http\Response as StatusCode;
use App\Services\Interfaces\AuthServiceInterface;
use App\Services\Interfaces\CartServiceInterface;
use App\Services\Interfaces\OrdersServiceInterface;
use App\Services\Interfaces\ProductsServiceInterface;
use App\Services\Interfaces\DiscountsServiceInterface;
use App\Services\Interfaces\AttributesServiceInterface;
use App\Services\Interfaces\CategoriesServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DiscountsServiceInterface::class, DiscountsService::class);
        $this->app->bind(OrdersServiceInterface::class, OrdersService::class);
        $this->app->bind(ProductsServiceInterface::class, ProductsService::class);
        $this->app->bind(CategoriesServiceInterface::class, CategoriesService::class);
        $this->app->bind(AttributesServiceInterface::class, AttributesService::class);
        $this->app->bind(CartServiceInterface::class, CartService::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip())->response(function (Request $request, array $headers) {
                return response()->json([
                    'message' => 'Превышен лимит запросов. Попробуйте позже.'
                ], StatusCode::HTTP_TOO_MANY_REQUESTS);
            });
        });

        Products::observe(ProductsObserver::class);
        Categories::observe(CategoriesObserver::class);
        Orders::observe(OrdersObserver::class);
    }
}
