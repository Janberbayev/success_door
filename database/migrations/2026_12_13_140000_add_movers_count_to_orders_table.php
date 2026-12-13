<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'movers_count')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedTinyInteger('movers_count')->default(0)->after('vehicle_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'movers_count')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('movers_count');
            });
        }
    }
};
