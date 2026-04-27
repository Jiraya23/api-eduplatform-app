<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter created_by et updated_by à base_entities.
     * 
     * Cette migration s'exécute APRÈS la création de users
     * pour éviter la dépendance circulaire.
     */
    public function up(): void
    {
        Schema::table('base_entities', function (Blueprint $table) {
            $table->foreignId('created_by')
                  ->nullable()
                  ->after('updated_at')
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('updated_by')
                  ->nullable()
                  ->after('created_by')
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('base_entities', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            $table->dropColumn(['created_by', 'updated_by']);
        });
    }
};
