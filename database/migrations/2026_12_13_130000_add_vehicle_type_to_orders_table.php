<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('vehicle_type')->nullable()->after('move_size');
            $table->unsignedTinyInteger('movers_count')->default(0)->after('vehicle_type');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['vehicle_type', 'movers_count']);
        });
    }
};
