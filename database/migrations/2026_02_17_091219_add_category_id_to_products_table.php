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
        Schema::table('products', function (Blueprint $table) {
            // Ajouter la colonne category_id
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('category');
                $table->foreign('category_id')
                      ->references('id')
                      ->on('categories')
                      ->onDelete('set null');
            }

            // Ajouter supplier_id si elle n'existe pas
            if (!Schema::hasColumn('products', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('category_id');
                $table->foreign('supplier_id')
                      ->references('id')
                      ->on('suppliers')
                      ->onDelete('set null');
            }

            // Ajouter brand si elle n'existe pas
            if (!Schema::hasColumn('products', 'brand')) {
                $table->string('brand')->nullable()->after('supplier_id');
            }

            // Ajouter sub_category si elle n'existe pas
            if (!Schema::hasColumn('products', 'sub_category')) {
                $table->string('sub_category')->nullable()->after('brand');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['supplier_id']);
            $table->dropColumn(['category_id', 'supplier_id', 'brand', 'sub_category']);
        });
    }
};
