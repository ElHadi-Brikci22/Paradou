<?php

namespace App\Providers;

use App\Models\GarmentItem;
use App\Models\GarmentSubcategory;
use App\Models\GarmentTarget;
use App\Models\Service;
use App\Models\ServicePrice;
use App\Services\CatalogCacheService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        $invalidateCatalogCache = static fn () => CatalogCacheService::clear();

        foreach ([GarmentItem::class, GarmentTarget::class, GarmentSubcategory::class, Service::class, ServicePrice::class] as $modelClass) {
            $modelClass::saved($invalidateCatalogCache);
            $modelClass::deleted($invalidateCatalogCache);
        }
    }
}
