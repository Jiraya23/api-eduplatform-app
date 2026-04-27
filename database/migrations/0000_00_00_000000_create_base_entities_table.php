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
        Schema::create('base_entities', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 50); // 'formation', 'lecon', 'user', etc.
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            // Note: created_by et updated_by ajoutés après dans migration séparée
            // pour éviter dépendance circulaire avec users
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base_entities');
    }
};
