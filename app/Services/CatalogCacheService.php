<?php

namespace App\Services;

use App\Models\GarmentItem;
use App\Models\GarmentSubcategory;
use App\Models\GarmentTarget;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class CatalogCacheService
{
    public const CHECKOUT_CACHE_KEY = 'paradou.checkout_catalog_json_v1';
    public const POS_BOOTSTRAP_CACHE_KEY = 'paradou.pos_bootstrap_catalog_json_v1';

    /**
     * Get cached compact catalog datasets for the Checkout POS screen.
     * Stored as JSON string so file-cache unserialization never relies on PHP object deserialization.
     */
    public static function getCheckoutCatalog(): array
    {
        $json = Cache::remember(self::CHECKOUT_CACHE_KEY, 3600, function () {
            $services = Service::orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get(['id', 'name', 'code', 'price', 'wholesale_price', 'sort_order'])
                ->toArray();

            $targets = GarmentTarget::orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get()
                ->toArray();

            $subcategories = GarmentSubcategory::orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get(['id', 'garment_target_id', 'name', 'sort_order'])
                ->toArray();

            $items = GarmentItem::select([
                'id',
                'name',
                'garment_target_id',
                'garment_subcategory_id',
                'pieces_count',
                'image_path',
                'standard_weight',
                'is_carpet',
                'unit_type',
            ])
                ->with(['servicePrices:garment_item_id,service_id,price,wholesale_price'])
                ->get()
                ->toArray();

            return json_encode([
                'services' => $services,
                'targets' => $targets,
                'subcategories' => $subcategories,
                'items' => $items,
            ]);
        });

        $decoded = json_decode($json, false);

        return [
            'services' => collect($decoded->services ?? []),
            'targets' => collect($decoded->targets ?? []),
            'subcategories' => collect($decoded->subcategories ?? []),
            'items' => $decoded->items ?? [],
        ];
    }

    /**
     * Get cached catalog datasets for the POS Offline Bootstrap API.
     */
    public static function getPosBootstrapCatalog(): array
    {
        $json = Cache::remember(self::POS_BOOTSTRAP_CACHE_KEY, 3600, function () {
            $targets = GarmentTarget::has('garmentItems')
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get(['id', 'name', 'sort_order'])
                ->toArray();

            $subcategories = GarmentSubcategory::has('garmentItems')
                ->orderBy('garment_target_id')
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get(['id', 'garment_target_id', 'name', 'sort_order'])
                ->toArray();

            $services = Service::orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get(['id', 'name', 'code', 'price', 'wholesale_price', 'sort_order'])
                ->toArray();

            $items = GarmentItem::select([
                'id',
                'name',
                'garment_target_id',
                'garment_subcategory_id',
                'pieces_count',
                'standard_weight',
                'is_carpet',
                'unit_type',
                'image_path',
            ])
                ->with('servicePrices:garment_item_id,service_id,price,wholesale_price')
                ->get()
                ->map(function ($item) {
                    $pricesMap = [];
                    foreach ($item->servicePrices as $sp) {
                        $pricesMap[$sp->service_id] = floatval($sp->price);
                    }

                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'garment_target_id' => $item->garment_target_id,
                        'garment_subcategory_id' => $item->garment_subcategory_id,
                        'pieces_count' => intval($item->pieces_count ?? 1),
                        'standard_weight' => $item->standard_weight ? floatval($item->standard_weight) : null,
                        'is_carpet' => (bool) $item->is_carpet,
                        'unit_type' => $item->unit_type ?? 'piece',
                        'image_path' => $item->image_path ? asset($item->image_path) : null,
                        'prices' => $pricesMap,
                    ];
                })
                ->values()
                ->toArray();

            return json_encode([
                'targets' => $targets,
                'subcategories' => $subcategories,
                'services' => $services,
                'items' => $items,
            ]);
        });

        return json_decode($json, true) ?? [
            'targets' => [],
            'subcategories' => [],
            'services' => [],
            'items' => [],
        ];
    }

    /**
     * Invalidate all cached catalog datasets when catalog or prices change.
     */
    public static function clear(): void
    {
        Cache::forget(self::CHECKOUT_CACHE_KEY);
        Cache::forget(self::POS_BOOTSTRAP_CACHE_KEY);
    }
}
