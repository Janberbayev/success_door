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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('from_address');
            $table->string('to_address');
            $table->string('move_type');
            $table->string('move_size');
            $table->unsignedInteger('estimated_price')->nullable();
            $table->date('move_date')->nullable();
            $table->time('move_time')->nullable();
            $table->string('client_name');
            $table->string('client_phone');
            $table->text('comment')->nullable();
            $table->string('status')->default('new'); // new, in_progress, done, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
