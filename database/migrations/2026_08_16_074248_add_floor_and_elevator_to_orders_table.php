<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedTinyInteger('from_floor')->nullable()->after('from_address');
            $table->string('from_elevator', 20)->nullable()->after('from_floor');
            $table->unsignedTinyInteger('to_floor')->nullable()->after('to_address');
            $table->string('to_elevator', 20)->nullable()->after('to_floor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['from_floor', 'from_elevator', 'to_floor', 'to_elevator']);
        });
    }
};
