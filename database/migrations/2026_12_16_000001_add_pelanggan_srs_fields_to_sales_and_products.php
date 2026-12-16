<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'image')) {
                $table->string('image', 255)->nullable()->after('name');
            }
        });

        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'needed_date')) {
                $table->date('needed_date')->nullable()->after('date');
            }
            if (!Schema::hasColumn('sales', 'pickup_method')) {
                $table->string('pickup_method', 20)->default('delivery')->after('type');
            }
            if (!Schema::hasColumn('sales', 'stock_restored')) {
                $table->boolean('stock_restored')->default(false)->after('shipping_status');
            }
            if (!Schema::hasColumn('sales', 'refund_status')) {
                $table->string('refund_status', 20)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('sales', 'courier_name')) {
                $table->string('courier_name', 120)->nullable()->after('delivery_estimated_at');
            }
            if (!Schema::hasColumn('sales', 'courier_phone')) {
                $table->string('courier_phone', 30)->nullable()->after('courier_name');
            }
            if (!Schema::hasColumn('sales', 'shipping_notes')) {
                $table->string('shipping_notes', 255)->nullable()->after('courier_phone');
            }
            if (!Schema::hasColumn('sales', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('delivery_estimated_at');
            }
            if (!Schema::hasColumn('sales', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('delivered_at');
            }
            if (!Schema::hasColumn('sales', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('cancelled_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $cols = [
                'needed_date',
                'pickup_method',
                'stock_restored',
                'refund_status',
                'courier_name',
                'courier_phone',
                'shipping_notes',
                'delivered_at',
                'cancelled_at',
                'rejected_at',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('sales', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
