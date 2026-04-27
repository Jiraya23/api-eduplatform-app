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
        Schema::create('ressources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->foreignId('lecon_id')
                  ->constrained('lecons', 'id') 
                  ->cascadeOnDelete();
                  
            $table->string('nom');
            $table->string('url', 500);
            $table->enum('type', ['PDF', 'IMAGE', 'DOCUMENT', 'VIDEO', 'CODE']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ressources');
    }
};
