<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            // Ajouter les colonnes pour les services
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

            if (!Schema::hasColumn('stock_movements', 'service_destination')) {
                $table->string('service_destination')->nullable()->after('service_type');
            }

            if (!Schema::hasColumn('stock_movements', 'requester_name')) {
                $table->string('requester_name')->nullable()->after('service_destination');
            }

            if (!Schema::hasColumn('stock_movements', 'approved_by')) {
                $table->string('approved_by')->nullable()->after('requester_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn([
                'service_type',
                'service_destination',
                'requester_name',
                'approved_by'
            ]);
        });
    }
};
