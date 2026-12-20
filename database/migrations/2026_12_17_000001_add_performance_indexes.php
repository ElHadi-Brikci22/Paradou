<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'order_date')) {
                $table->index('order_date', 'orders_order_date_idx');
            }
            if (Schema::hasColumn('orders', 'status')) {
                $table->index('status', 'orders_status_idx');
            }
            if (Schema::hasColumn('orders', 'payment_status')) {
                $table->index('payment_status', 'orders_payment_status_idx');
            }
            if (Schema::hasColumn('orders', 'is_wholesale')) {
                $table->index('is_wholesale', 'orders_is_wholesale_idx');
            }
            if (Schema::hasColumn('orders', 'delivered_at')) {
                $table->index('delivered_at', 'orders_delivered_at_idx');
            }
            if (Schema::hasColumn('orders', 'balance_amount')) {
                $table->index('balance_amount', 'orders_balance_amount_idx');
            }
            if (Schema::hasColumns('orders', ['status', 'order_date'])) {
                $table->index(['status', 'order_date'], 'orders_status_date_idx');
            }
            if (Schema::hasColumns('orders', ['is_wholesale', 'ticket_number'])) {
                $table->index(['is_wholesale', 'ticket_number'], 'orders_wholesale_ticket_idx');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'status')) {
                $table->index('status', 'order_items_status_idx');
            }
        });

        Schema::table('expenses', function (Blueprint $table) {
            if (Schema::hasColumn('expenses', 'expense_date')) {
                $table->index('expense_date', 'expenses_expense_date_idx');
            }
            if (Schema::hasColumn('expenses', 'category')) {
                $table->index('category', 'expenses_category_idx');
            }
        });

        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'name')) {
                $table->index('name', 'clients_name_idx');
            }
            if (Schema::hasColumn('clients', 'phone')) {
                $table->index('phone', 'clients_phone_idx');
            }
            if (Schema::hasColumn('clients', 'credit')) {
                $table->index('credit', 'clients_credit_idx');
            }
        });

        Schema::table('garment_items', function (Blueprint $table) {
            if (Schema::hasColumn('garment_items', 'name')) {
                $table->index('name', 'garment_items_name_idx');
            }
            if (Schema::hasColumn('garment_items', 'is_carpet')) {
                $table->index('is_carpet', 'garment_items_is_carpet_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_order_date_idx');
            $table->dropIndex('orders_status_idx');
            $table->dropIndex('orders_payment_status_idx');
            $table->dropIndex('orders_is_wholesale_idx');
            $table->dropIndex('orders_delivered_at_idx');
            $table->dropIndex('orders_balance_amount_idx');
            $table->dropIndex('orders_status_date_idx');
            $table->dropIndex('orders_wholesale_ticket_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('order_items_status_idx');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex('expenses_expense_date_idx');
            $table->dropIndex('expenses_category_idx');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex('clients_name_idx');
            $table->dropIndex('clients_phone_idx');
            $table->dropIndex('clients_credit_idx');
        });

        Schema::table('garment_items', function (Blueprint $table) {
            $table->dropIndex('garment_items_name_idx');
            $table->dropIndex('garment_items_is_carpet_idx');
        });
    }
};
