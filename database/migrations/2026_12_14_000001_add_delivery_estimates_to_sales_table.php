<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'distance_km')) {
                $table->decimal('distance_km', 6, 2)->nullable()->default(5)->after('delivery_address');
            }
            if (!Schema::hasColumn('sales', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('paid_at');
            }
            if (!Schema::hasColumn('sales', 'packing_estimated_at')) {
                $table->timestamp('packing_estimated_at')->nullable()->after('confirmed_at');
            }
            if (!Schema::hasColumn('sales', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('packing_estimated_at');
            }
            if (!Schema::hasColumn('sales', 'delivery_estimated_at')) {
                $table->timestamp('delivery_estimated_at')->nullable()->after('shipped_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $cols = ['distance_km', 'confirmed_at', 'packing_estimated_at', 'shipped_at', 'delivery_estimated_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('sales', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
