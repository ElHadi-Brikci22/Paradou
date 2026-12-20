<?php
/**
 * ============================================================================
 * PARADOU POS - Système de Caisse Tactile & Encaissement
 * ----------------------------------------------------------------------------
 * Conçu et développé par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Services\CatalogCacheService;
use App\Services\RubricsService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private RubricsService $rubricsService)
    {
    }

    /**
     * Display the tactile checkout main screen.
     */
    public function index(Request $request)
    {
        $catalog = CatalogCacheService::getCheckoutCatalog();
        $services = $catalog['services'];
        $targets = $catalog['targets'];
        $subcategories = $catalog['subcategories'];
        $items = $catalog['items'];

        $editingOrder = null;
        if ($request->has('order_id')) {
            $editingOrder = Order::with(['client', 'orderItems.service', 'orderItems.garmentItem'])->find($request->input('order_id'));

            if ($editingOrder) {
                if (auth()->user()->role !== 'admin') {
                    abort(403, 'Seul un administrateur peut modifier une commande.');
                }
                if ($editingOrder->status !== 'pending') {
                    abort(422, 'Seules les commandes en cours peuvent être modifiées.');
                }
            }
        }

        $rubrics = $this->rubricsService->getAll(true);
        $colors = $rubrics['colors'];
        $defects = $rubrics['defects'];
        $stains = $rubrics['stains'];
        $patterns = $rubrics['patterns'];
        $optionImagePaths = $this->rubricsService->getOptionImagePaths($rubrics, true);

        $nextTicketNumber = Order::generateNextTicketNumber(false);
        $nextWholesaleTicketNumber = Order::generateNextTicketNumber(true);

        $guestClient = Client::firstOrCreate(
            ['code' => 'GUEST'],
            [
                'name' => 'Client Passage',
                'discount_percent' => 0,
                'credit' => 0.00,
            ]
        );

        return view('checkout.index', compact(
            'services',
            'targets',
            'subcategories',
            'items',
            'colors',
            'patterns',
            'defects',
            'stains',
            'optionImagePaths',
            'nextTicketNumber',
            'nextWholesaleTicketNumber',
            'guestClient',
            'editingOrder'
        ));
    }

    /**
     * Serve option images dynamically (colors, patterns, defects, stains).
     */
    public function getOptionImage($type, $name)
    {
        $image = $this->rubricsService->resolveOptionImage((string) $type, (string) $name);

        return response($image['content'], 200)
            ->header('Content-Type', $image['mime'])
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
