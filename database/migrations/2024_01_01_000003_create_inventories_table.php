<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('physical_quantity');
            $table->integer('theoretical_quantity');
            $table->integer('difference');
            $table->text('remarks')->nullable();
            $table->date('inventory_date');
            $table->string('created_by')->nullable();
            $table->timestamps();

            // Seulement un index
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
