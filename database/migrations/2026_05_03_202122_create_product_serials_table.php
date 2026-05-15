<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_serials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('serial_number');
            $table->enum('status', ['in_stock', 'used', 'lost'])->default('in_stock');
            $table->foreignId('stock_movement_in_id')->nullable()->constrained('stock_movements')->nullOnDelete();
            $table->foreignId('stock_movement_out_id')->nullable()->constrained('stock_movements')->nullOnDelete();
            $table->timestamps();
            $table->unique('serial_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_serials');
    }
};