<?php
/**
 * ============================================================================
 * PARADOU POS - Matrice Tarifaire & Gestion des Prix
 * ----------------------------------------------------------------------------
 * Conçu et développé par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GarmentItem;
use App\Models\GarmentTarget;
use App\Models\Service;
use App\Models\ServicePrice;
use Illuminate\Support\Facades\DB;

class PriceController extends Controller
{
    /**
     * Display the price management dashboard.
     */
    public function index()
    {
        $targets = GarmentTarget::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $services = Service::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        
        // Load items with target and servicePrices
        $items = GarmentItem::with(['garmentTarget', 'servicePrices'])->get();

        return view('admin.prices.index', compact('targets', 'services', 'items'));
    }

    /**
     * Update or create the price for a specific garment item and service.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'garment_item_id' => 'required|exists:garment_items,id',
            'service_id' => 'required|exists:services,id',
            'price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'standard_weight' => 'nullable|numeric|min:0',
        ]);

        $garmentItemId = $validated['garment_item_id'];
        $serviceId = $validated['service_id'];
        $price = $request->input('price');
        $wholesalePrice = $request->input('wholesale_price');
        $service = Service::find($serviceId);

        // If standard_weight is explicitly provided, update garment_item
        $item = null;
        if ($request->has('standard_weight') && $request->input('standard_weight') !== null && $request->input('standard_weight') !== '') {
            $item = GarmentItem::find($garmentItemId);
            if ($item) {
                $rawWeight = $request->input('standard_weight');
                $item->update([
                    'standard_weight' => floatval($rawWeight)
                ]);
            }
        }

        // For Au Kilo service, if price wasn't specified at item level, automatically use service price
        if ($service && $service->isKilo() && ($price === null || $price === '')) {
            if ($service->price !== null) {
                $servicePrice = ServicePrice::updateOrCreate(
                    ['garment_item_id' => $garmentItemId, 'service_id' => $serviceId],
                    [
                        'price' => floatval($service->price),
                        'wholesale_price' => $service->wholesale_price !== null ? floatval($service->wholesale_price) : null
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Poids standard enregistré avec succès.',
                'item' => $item
            ]);
        }

        // If both inputs are empty/null, remove the pricing row
        if (($price === null || $price === '') && ($wholesalePrice === null || $wholesalePrice === '')) {
            ServicePrice::where('garment_item_id', $garmentItemId)
                ->where('service_id', $serviceId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tarif supprimé avec succès.',
                'action' => 'deleted'
            ]);
        }

        $existingPrice = ServicePrice::where('garment_item_id', $garmentItemId)
            ->where('service_id', $serviceId)
            ->first();

        $finalPrice = ($price !== null && $price !== '') 
            ? floatval($price) 
            : ($existingPrice ? floatval($existingPrice->price) : 0.00);

        $finalWholesale = ($wholesalePrice !== null && $wholesalePrice !== '') 
            ? floatval($wholesalePrice) 
            : null;

        // Update or create pricing
        $servicePrice = ServicePrice::updateOrCreate(
            ['garment_item_id' => $garmentItemId, 'service_id' => $serviceId],
            [
                'price' => $finalPrice,
                'wholesale_price' => $finalWholesale
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tarif mis à jour avec succès.',
            'data' => $servicePrice
        ]);
    }

    /**
     * Bulk update prices for multiple items in a service.
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'items' => 'required|array',
            'items.*.garment_item_id' => 'required|exists:garment_items,id',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.wholesale_price' => 'nullable|numeric|min:0',
            'items.*.standard_weight' => 'nullable|numeric|min:0',
        ]);

        $serviceId = $validated['service_id'];
        $service = Service::find($serviceId);
        $updatedCount = 0;
        $deletedCount = 0;

        DB::transaction(function () use ($validated, $serviceId, $service, &$updatedCount, &$deletedCount) {
            foreach ($validated['items'] as $itemData) {
                $itemId = $itemData['garment_item_id'];
                $price = $itemData['price'] ?? null;
                $wholesalePrice = $itemData['wholesale_price'] ?? null;
                $weight = $itemData['standard_weight'] ?? null;

                // Update weight if explicitly provided
                if ($weight !== null && $weight !== '') {
                    GarmentItem::where('id', $itemId)->update([
                        'standard_weight' => floatval($weight)
                    ]);
                }

                // If kilo service without explicit price, use service price
                if ($service && $service->isKilo() && ($price === null || $price === '')) {
                    if ($service->price !== null) {
                        ServicePrice::updateOrCreate(
                            ['garment_item_id' => $itemId, 'service_id' => $serviceId],
                            [
                                'price' => floatval($service->price),
                                'wholesale_price' => $service->wholesale_price !== null ? floatval($service->wholesale_price) : null
                            ]
                        );
                        $updatedCount++;
                    }
                    continue;
                }

                // If both price and wholesale are empty/null, remove row
                if (($price === null || $price === '') && ($wholesalePrice === null || $wholesalePrice === '')) {
                    ServicePrice::where('garment_item_id', $itemId)
                        ->where('service_id', $serviceId)
                        ->delete();
                    $deletedCount++;
                    continue;
                }

                $existing = ServicePrice::where('garment_item_id', $itemId)
                    ->where('service_id', $serviceId)
                    ->first();

                $finalPrice = ($price !== null && $price !== '') 
                    ? floatval($price) 
                    : ($existing ? floatval($existing->price) : 0.00);

                $finalWholesale = ($wholesalePrice !== null && $wholesalePrice !== '') 
                    ? floatval($wholesalePrice) 
                    : null;

                ServicePrice::updateOrCreate(
                    ['garment_item_id' => $itemId, 'service_id' => $serviceId],
                    [
                        'price' => $finalPrice,
                        'wholesale_price' => $finalWholesale
                    ]
                );
                $updatedCount++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Enregistrement réussi : {$updatedCount} tarif(s) mis à jour, {$deletedCount} supprimé(s).",
            'updated_count' => $updatedCount,
            'deleted_count' => $deletedCount
        ]);
    }

    /**
     * Update the uniform price for a service (e.g. Au Kilo service-wide price per kg).
     */
    public function updateServicePrice(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $price = $request->filled('price') ? floatval($request->input('price')) : null;
        $wholesalePrice = $request->filled('wholesale_price') ? floatval($request->input('wholesale_price')) : null;

        $service->update([
            'price' => $price,
            'wholesale_price' => $wholesalePrice,
        ]);

        // If Au Kilo, synchronize across all items
        if ($service->isKilo() && $price !== null) {
            $items = GarmentItem::all();
            foreach ($items as $item) {
                ServicePrice::updateOrCreate(
                    ['garment_item_id' => $item->id, 'service_id' => $service->id],
                    [
                        'price' => $price,
                        'wholesale_price' => $wholesalePrice,
                    ]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Tarif unique du service enregistré avec succès pour tous les articles.',
            'service' => $service
        ]);
    }
}
