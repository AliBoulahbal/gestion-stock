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
            // Ajouter la colonne service_type si elle n'existe pas
            if (!Schema::hasColumn('stock_movements', 'service_type')) {
                $table->enum('service_type', [
                    'hebergement',
                    'restauration',
                    'administration',
                    'maintenance',
                    'transport',
                    'nettoyage',
                    'securite',
                    'autre'
                ])->nullable()->after('movement_type');
            }

            // Ajouter la colonne service_destination si elle n'existe pas
            if (!Schema::hasColumn('stock_movements', 'service_destination')) {
                $table->string('service_destination', 255)->nullable()->after('service_type');
            }

            // Ajouter la colonne requester_name si elle n'existe pas
            if (!Schema::hasColumn('stock_movements', 'requester_name')) {
                $table->string('requester_name', 255)->nullable()->after('service_destination');
            }

            // Ajouter la colonne approved_by si elle n'existe pas
            if (!Schema::hasColumn('stock_movements', 'approved_by')) {
                $table->string('approved_by', 255)->nullable()->after('requester_name');
            }

            // Ajouter des index pour améliorer les performances des recherches
            $table->index('service_type');
            $table->index('service_destination');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex(['service_type']);
            $table->dropIndex(['service_destination']);

            $table->dropColumn([
                'service_type',
                'service_destination',
                'requester_name',
                'approved_by'
            ]);
        });
    }
};
