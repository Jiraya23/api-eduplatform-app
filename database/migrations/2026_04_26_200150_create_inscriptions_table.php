<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->foreignId('user_id')
                 ->constrained('users', 'id')
                 ->cascadeOnDelete();

            $table->foreignId('formation_id')
                 ->constrained('formations', 'id')
                 ->cascadeOnDelete();

            $table->dateTime('date_inscription')->useCurrent();
            $table->decimal('completion_pourcentage', 5, 2)->default(0);
            $table->dateTime('date_derniere_activite')->nullable();
            $table->boolean('certificat_delivre')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'formation_id']);
            $table->index(['user_id']);
            $table->index(['formation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
