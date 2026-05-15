<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit')->default('un');
            $table->integer('min_stock')->default(10);
            $table->integer('ideal_stock')->default(30);
            $table->boolean('enable_serial')->default(false);
            $table->decimal('cost_average', 12, 4)->default(0);
            $table->integer('current_stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};