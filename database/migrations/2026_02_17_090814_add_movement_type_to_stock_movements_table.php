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
        Schema::table('stock_movements', function (Blueprint $table) {
            // Ajouter la colonne movement_type avec une valeur par défaut 'stock'
            if (!Schema::hasColumn('stock_movements', 'movement_type')) {
                $table->enum('movement_type', ['stock', 'service'])
                      ->default('stock')
                      ->after('type');
            }

            // Ajouter les colonnes pour les services
            if (!Schema::hasColumn('stock_movements', 'service_name')) {
                $table->string('service_name')->nullable()->after('remarks');
            }

            if (!Schema::hasColumn('stock_movements', 'service_description')) {
                $table->text('service_description')->nullable()->after('service_name');
            }

            // Ajouter supplier_id si elle n'existe pas
            if (!Schema::hasColumn('stock_movements', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('customer');
                $table->foreign('supplier_id')
                      ->references('id')
                      ->on('suppliers')
                      ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn(['movement_type', 'service_name', 'service_description', 'supplier_id']);
        });
    }
};
