<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modify users role & add phone/address
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 25)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
        });

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('pelanggan')->change();
            });
        } else {
            try {
                DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(30) DEFAULT 'pelanggan'");
            } catch (\Throwable $e) {
                // fallback if not mysql or already modified
            }
        }

        // 2. Add user_id to customers table
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('customers', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
        });

        // 3. Add order type & delivery address to sales table & expand status
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'type')) {
                $table->string('type', 20)->default('offline')->after('user_id'); // 'online' / 'offline'
            }
            if (!Schema::hasColumn('sales', 'delivery_address')) {
                $table->text('delivery_address')->nullable()->after('notes');
            }
        });

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('sales', function (Blueprint $table) {
                $table->string('status', 30)->default('completed')->change();
            });
        } else {
            try {
                DB::statement("ALTER TABLE sales MODIFY COLUMN status VARCHAR(30) DEFAULT 'completed'");
            } catch (\Throwable $e) {
                // fallback
            }
        }
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('sales', 'delivery_address')) {
                $table->dropColumn('delivery_address');
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('customers', 'email')) {
                $table->dropColumn('email');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'address')) {
                $table->dropColumn('address');
            }
        });
    }
};

