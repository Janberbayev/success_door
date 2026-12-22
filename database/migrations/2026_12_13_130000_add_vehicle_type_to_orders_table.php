<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'vehicle_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('vehicle_type')->nullable();
            });
        }

        if (! Schema::hasColumn('orders', 'movers_count')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedTinyInteger('movers_count')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('orders', 'vehicle_type') ? 'vehicle_type' : null,
                Schema::hasColumn('orders', 'movers_count') ? 'movers_count' : null,
            ]));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
