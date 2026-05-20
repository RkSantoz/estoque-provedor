<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('equipment_holds', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('equipment_type');
            $table->string('serial_number')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['pending', 'returned'])->default('pending');
            $table->date('registered_date');
            $table->date('returned_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('equipment_holds');
    }
};
