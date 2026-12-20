<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('payment_type', 50)->comment('advance, delivery_balance, credit_settlement');
            $table->string('payment_method', 50)->default('cash')->nullable();
            $table->dateTime('payment_date');
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['payment_date']);
            $table->index(['order_id', 'payment_date']);
            $table->index(['user_id', 'payment_date']);
            $table->index(['payment_type']);
        });

        // Backfill existing orders with payments
        $orders = DB::table('orders')->where('paid_amount', '>', 0)->get();
        $records = [];

        foreach ($orders as $order) {
            $paid = floatval($order->paid_amount);
            if ($paid <= 0) {
                continue;
            }

            $orderDate = $order->order_date;
            $deliveryDate = $order->actual_delivery_date;

            $isCrossDate = !empty($deliveryDate) &&
                Carbon::parse($orderDate)->format('Y-m-d') !== Carbon::parse($deliveryDate)->format('Y-m-d');

            if ($isCrossDate) {
                $records[] = [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $paid,
                    'payment_type' => 'delivery_balance',
                    'payment_method' => 'cash',
                    'payment_date' => $deliveryDate,
                    'notes' => 'Rattrapage historique (solde au retrait)',
                    'created_at' => $deliveryDate,
                    'updated_at' => $deliveryDate,
                ];
            } else {
                $records[] = [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $paid,
                    'payment_type' => 'advance',
                    'payment_method' => 'cash',
                    'payment_date' => $orderDate,
                    'notes' => 'Rattrapage historique (acompte au dépôt)',
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ];
            }
        }

        if (!empty($records)) {
            foreach (array_chunk($records, 100) as $chunk) {
                DB::table('order_payments')->insert($chunk);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_payments');
    }
};
