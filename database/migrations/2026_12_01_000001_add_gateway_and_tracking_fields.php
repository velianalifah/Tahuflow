<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add is_active to users so Admin can activate/deactivate customer accounts
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // 2. Enhance sales table for online ordering, payment status, and delivery tracking
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('status'); // unpaid, paid, failed, expired
            }
            if (!Schema::hasColumn('sales', 'shipping_status')) {
                $table->string('shipping_status', 30)->default('waiting')->after('payment_status'); // waiting, confirmed, packing, shipping, delivered, cancelled, rejected
            }
            if (!Schema::hasColumn('sales', 'payment_gateway_ref')) {
                $table->string('payment_gateway_ref', 80)->nullable()->after('shipping_status');
            }
            if (!Schema::hasColumn('sales', 'bank_code')) {
                $table->string('bank_code', 30)->nullable()->after('payment_gateway_ref');
            }
            if (!Schema::hasColumn('sales', 'va_number')) {
                $table->string('va_number', 50)->nullable()->after('bank_code');
            }
            if (!Schema::hasColumn('sales', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('va_number');
            }
            if (!Schema::hasColumn('sales', 'rejection_reason')) {
                $table->string('rejection_reason', 255)->nullable()->after('notes');
            }
        });

        // 3. Enhance payments table for Sandbox Bank Transfer Payment Gateway & Webhook callback
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'gateway_reference')) {
                $table->string('gateway_reference', 80)->nullable()->after('method');
            }
            if (!Schema::hasColumn('payments', 'bank_name')) {
                $table->string('bank_name', 40)->nullable()->after('gateway_reference');
            }
            if (!Schema::hasColumn('payments', 'va_number')) {
                $table->string('va_number', 50)->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('payments', 'status')) {
                $table->string('status', 30)->default('pending')->after('va_number'); // pending, settlement, failed, expired
            }
            if (!Schema::hasColumn('payments', 'signature')) {
                $table->string('signature', 128)->nullable()->after('status');
            }
            if (!Schema::hasColumn('payments', 'payload')) {
                $table->text('payload')->nullable()->after('signature');
            }
            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payload');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $cols = ['gateway_reference', 'bank_name', 'va_number', 'status', 'signature', 'payload', 'paid_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('sales', function (Blueprint $table) {
            $cols = ['payment_status', 'shipping_status', 'payment_gateway_ref', 'bank_code', 'va_number', 'paid_at', 'rejection_reason'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('sales', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
