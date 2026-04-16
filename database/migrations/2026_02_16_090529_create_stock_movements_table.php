<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->enum('type', ['IN', 'OUT']);
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('document_ref');
            $table->date('movement_date');
            $table->text('remarks')->nullable();
            $table->string('supplier')->nullable();
            $table->string('customer')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();

            // Seulement des indexes, pas de contraintes
            $table->index('product_id');
            $table->index('movement_date');
            $table->index('document_ref');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
