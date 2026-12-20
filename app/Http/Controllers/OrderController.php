<?php
/**
 * ============================================================================
 * PARADOU POS - Gestion des Commandes & Suivi des Dépôts
 * ----------------------------------------------------------------------------
 * Conçu et développé par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

namespace App\Http\Controllers;

use App\Models\GarmentItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Store a new checkout order ticket in the database.
     */
    public function store(Request $request)
    {
        $validated = $this->validateOrderPayload($request);

        try {
            $order = DB::transaction(function () use ($validated) {
                $isWholesale = filter_var($validated['is_wholesale'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $ticketNumber = $this->resolveStoreTicketNumber($validated['ticket_number'] ?? null, $isWholesale);

                $discountType = $validated['discount_type'] ?? 'percent';
                $discountPercent = floatval($validated['discount_percent'] ?? 0);
                if (Auth::user()->role !== 'admin' && $discountType === 'percent' && $discountPercent > 0) {
                    throw new \Exception('Les caissiers ne peuvent appliquer que des remises en montant fixe (DA).', 422);
                }

                $pricing = $this->calculatePricingAndItems($validated);

                $order = Order::create([
                    'ticket_number' => $ticketNumber,
                    'client_id' => $validated['client_id'],
                    'user_id' => Auth::id() ?: User::first()->id,
                    'status' => 'pending',
                    'is_paid' => $pricing['is_paid'],
                    'order_date' => now(),
                    'target_delivery_date' => Carbon::parse($validated['target_delivery_date']),
                    'actual_delivery_date' => null,
                    'discount_percent' => $pricing['discount_percent'],
                    'discount_type' => $pricing['discount_type'],
                    'discount_amount' => $pricing['discount_amount'],
                    'total_amount' => $pricing['total_amount'],
                    'total_weight' => $pricing['total_weight'],
                    'paid_amount' => $pricing['paid_amount'],
                    'balance_amount' => $pricing['balance_amount'],
                    'remarks' => $validated['remarks'] ?? null,
                    'is_express' => $pricing['is_express'],
                    'is_wholesale' => $isWholesale,
                ]);

                if ($pricing['paid_amount'] > 0) {
                    OrderPayment::create([
                        'order_id' => $order->id,
                        'user_id' => Auth::id() ?: $order->user_id,
                        'amount' => $pricing['paid_amount'],
                        'payment_type' => 'advance',
                        'payment_method' => 'cash',
                        'payment_date' => $order->order_date ?: now(),
                        'notes' => 'Acompte au dépôt',
                    ]);
                }

                $this->persistOrderItems($order, $pricing['items']);

                return $order;
            });

            return response()->json([
                'success' => true,
                'message' => 'Ticket créé avec succès.',
                'ticket_number' => $order->ticket_number,
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 422;

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du ticket : ' . $e->getMessage(),
            ], $status);
        }
    }

    /**
     * Update an existing order and its items (admin only, pending status only).
     */
    public function update(Request $request, $id)
    {
        if ($denied = $this->denyUnlessAdmin('modifier une commande')) {
            return $denied;
        }

        $validated = $this->validateOrderPayload($request);

        try {
            $order = Order::findOrFail($id);

            if ($order->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les commandes en cours peuvent être modifiées.',
                ], 422);
            }

            DB::transaction(function () use ($validated, $order) {
                $isWholesale = filter_var($validated['is_wholesale'] ?? $order->is_wholesale, FILTER_VALIDATE_BOOLEAN);
                $pricing = $this->calculatePricingAndItems($validated);

                $newTicketNumber = !empty($validated['ticket_number']) ? trim($validated['ticket_number']) : $order->ticket_number;
                if ($newTicketNumber !== $order->ticket_number) {
                    if (preg_match('/^GR-/i', $newTicketNumber)) {
                        $isWholesale = true;
                        $newTicketNumber = strtoupper($newTicketNumber);
                    }
                    if (Order::where('ticket_number', $newTicketNumber)->where('id', '!=', $order->id)->exists()) {
                        throw new \Exception("Le numéro de ticket #{$newTicketNumber} est déjà utilisé par une autre commande.", 422);
                    }
                }

                $order->update([
                    'client_id' => $validated['client_id'],
                    'ticket_number' => $newTicketNumber,
                    'discount_percent' => $pricing['discount_percent'],
                    'discount_type' => $pricing['discount_type'],
                    'discount_amount' => $pricing['discount_amount'],
                    'total_amount' => $pricing['total_amount'],
                    'total_weight' => $pricing['total_weight'],
                    'paid_amount' => $pricing['paid_amount'],
                    'balance_amount' => $pricing['balance_amount'],
                    'is_paid' => $pricing['is_paid'],
                    'target_delivery_date' => Carbon::parse($validated['target_delivery_date']),
                    'remarks' => $validated['remarks'] ?? null,
                    'is_express' => $pricing['is_express'],
                    'is_wholesale' => $isWholesale,
                ]);

                $this->syncPendingAdvancePayment($order, $pricing['paid_amount']);

                $order->orderItems()->delete();
                $this->persistOrderItems($order, $pricing['items']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Ticket modifié avec succès.',
                'ticket_number' => $order->ticket_number,
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification du ticket : ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a single order (admin only).
     */
    public function destroy($id)
    {
        if ($denied = $this->denyUnlessAdmin('supprimer une commande')) {
            return $denied;
        }

        try {
            $order = Order::findOrFail($id);

            DB::transaction(function () use ($order) {
                $order->payments()->delete();
                $order->orderItems()->delete();
                $order->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Commande supprimée avec succès.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la commande : ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk delete multiple orders (admin only).
     */
    public function bulkDestroy(Request $request)
    {
        if ($denied = $this->denyUnlessAdmin('supprimer des commandes')) {
            return $denied;
        }

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:orders,id',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $ids = $validated['ids'];
                OrderPayment::whereIn('order_id', $ids)->delete();
                OrderItem::whereIn('order_id', $ids)->delete();
                Order::whereIn('id', $ids)->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Commandes sélectionnées supprimées avec succès.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression groupée : ' . $e->getMessage(),
            ], 500);
        }
    }

    private function denyUnlessAdmin(string $action): ?JsonResponse
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => "Non autorisé. Seul un administrateur peut {$action}.",
            ], 403);
        }

        return null;
    }

    private function validateOrderPayload(Request $request): array
    {
        return $request->validate([
            'client_id' => 'required|exists:clients,id',
            'ticket_number' => 'nullable|string|max:50',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'discount_type' => 'nullable|string|in:percent,fixed',
            'discount_amount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'target_delivery_date' => 'required|date',
            'remarks' => 'nullable|string',
            'is_express' => 'nullable|boolean',
            'is_wholesale' => 'nullable|boolean',
            'total_weight' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.garment_item_id' => 'required|exists:garment_items,id',
            'items.*.pieces' => 'nullable|integer|min:1',
            'items.*.weight' => 'nullable|numeric|min:0',
            'items.*.length' => 'nullable|numeric|min:0',
            'items.*.width' => 'nullable|numeric|min:0',
            'items.*.area' => 'nullable|numeric|min:0',
            'items.*.is_measured' => 'nullable|boolean',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.colors' => 'nullable|array',
            'items.*.defects' => 'nullable|array',
            'items.*.stains' => 'nullable|array',
            'items.*.notes' => 'nullable|string',
        ]);
    }

    private function resolveStoreTicketNumber(?string $rawTicketNumber, bool &$isWholesale): string
    {
        $ticketNumber = !empty($rawTicketNumber) ? trim($rawTicketNumber) : null;
        if ($ticketNumber !== null && preg_match('/^GR-/i', $ticketNumber)) {
            $isWholesale = true;
            $ticketNumber = strtoupper($ticketNumber);
        }

        if (empty($ticketNumber) || ($isWholesale && !preg_match('/^GR-/i', $ticketNumber))) {
            $ticketNumber = Order::generateNextTicketNumber($isWholesale, true);
        }

        while (Order::lockForUpdate()->where('ticket_number', $ticketNumber)->exists()) {
            if ($isWholesale && preg_match('/^GR-(\d+)$/i', $ticketNumber, $m)) {
                $ticketNumber = Order::formatTicketNumber(intval($m[1]) + 1, true);
            } elseif (!$isWholesale && ctype_digit($ticketNumber)) {
                $ticketNumber = Order::formatTicketNumber(intval($ticketNumber) + 1, false);
            } else {
                $ticketNumber = Order::generateNextTicketNumber($isWholesale, true);
            }
        }

        return $ticketNumber;
    }

    private function calculatePricingAndItems(array $validated): array
    {
        $discountType = $validated['discount_type'] ?? 'percent';
        $discountPercent = floatval($validated['discount_percent'] ?? 0);
        $discountAmountInput = floatval($validated['discount_amount'] ?? 0);
        $paidAmount = floatval($validated['paid_amount']);
        $isExpress = filter_var($validated['is_express'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $subtotal = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $item) {
            $unitPrice = floatval($item['unit_price']);
            if ($isExpress) {
                $unitPrice *= 2;
            }

            $qty = floatval($item['quantity']);
            $garmentItem = GarmentItem::find($item['garment_item_id']);
            $isCarpet = $garmentItem && $garmentItem->isCarpet();
            $isMeasured = isset($item['is_measured']) && filter_var($item['is_measured'], FILTER_VALIDATE_BOOLEAN);

            $itemTotal = ($isCarpet && !$isMeasured) ? 0 : ($qty * $unitPrice);
            $subtotal += $itemTotal;

            $piecesPerGarment = $garmentItem ? max(1, intval($garmentItem->pieces_count ?: 1)) : 1;
            $itemPieces = (isset($item['pieces']) && intval($item['pieces']) > 0)
                ? intval($item['pieces'])
                : intval(ceil($qty * $piecesPerGarment));

            $preparedItems[] = [
                'service_id' => $item['service_id'],
                'garment_item_id' => $item['garment_item_id'],
                'pieces' => $itemPieces,
                'weight' => isset($item['weight']) && $item['weight'] !== '' ? floatval($item['weight']) : null,
                'length' => isset($item['length']) && $item['length'] !== '' ? floatval($item['length']) : null,
                'width' => isset($item['width']) && $item['width'] !== '' ? floatval($item['width']) : null,
                'area' => isset($item['area']) && $item['area'] !== '' ? floatval($item['area']) : null,
                'is_measured' => $isMeasured,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $itemTotal,
                'colors' => $item['colors'] ?? [],
                'defects' => $item['defects'] ?? [],
                'stains' => $item['stains'] ?? [],
                'is_ready' => false,
                'notes' => $item['notes'] ?? null,
            ];
        }

        if ($discountType === 'fixed') {
            $discountAmount = $discountAmountInput;
            $discountPercent = $subtotal > 0 ? round(($discountAmount / $subtotal) * 100) : 0;
        } else {
            $discountAmount = $subtotal * ($discountPercent / 100);
        }

        $totalAmount = max(0, $subtotal - $discountAmount);
        $balanceAmount = max(0, $totalAmount - $paidAmount);

        return [
            'is_express' => $isExpress,
            'discount_type' => $discountType,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'balance_amount' => $balanceAmount,
            'is_paid' => $balanceAmount <= 0,
            'total_weight' => isset($validated['total_weight']) && $validated['total_weight'] !== '' ? floatval($validated['total_weight']) : null,
            'items' => $preparedItems,
        ];
    }

    private function persistOrderItems(Order $order, array $preparedItems): void
    {
        foreach ($preparedItems as $row) {
            OrderItem::create(array_merge(['order_id' => $order->id], $row));
        }
    }

    private function syncPendingAdvancePayment(Order $order, float $paidAmount): void
    {
        $advancePayment = OrderPayment::where('order_id', $order->id)
            ->where('payment_type', 'advance')
            ->first();

        if ($paidAmount > 0) {
            if ($advancePayment) {
                $advancePayment->update([
                    'amount' => $paidAmount,
                    'user_id' => Auth::id() ?: $order->user_id,
                ]);
            } else {
                OrderPayment::create([
                    'order_id' => $order->id,
                    'user_id' => Auth::id() ?: $order->user_id,
                    'amount' => $paidAmount,
                    'payment_type' => 'advance',
                    'payment_method' => 'cash',
                    'payment_date' => $order->order_date ?: now(),
                    'notes' => 'Acompte au dépôt (modifié)',
                ]);
            }
        } elseif ($advancePayment) {
            $advancePayment->delete();
        }
    }
}
