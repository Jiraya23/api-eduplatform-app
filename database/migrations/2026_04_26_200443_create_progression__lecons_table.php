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
        Schema::create('progression__lecons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->foreignId('inscription_id')
                  ->constrained('inscriptions', 'id')
                  ->cascadeOnDelete();
                  
            $table->foreignId('lecon_id')
                  ->constrained('lecons', 'id')
                  ->cascadeOnDelete();

            $table->decimal('pourcentage', 5, 2)->default(0);
            $table->integer('temps_passe_secondes')->default(0);
            $table->integer('derniere_position_video')->default(0);
            $table->boolean('est_terminee')->default(false);
            $table->timestamp('date_derniere_mise_a_jour')->useCurrent();
            
            $table->unique(['inscription_id', 'lecon_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progression__lecons');
    }
};
