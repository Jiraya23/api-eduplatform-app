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
        Schema::create('lecons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->foreignId('module_id')
                  ->constrained('modules', 'id')
                  ->cascadeOnDelete();
                  
            $table->string('titre');
            $table->text('contenu_texte')->nullable();
            $table->json('contenu_sections')->nullable();
            $table->json('key_principles')->nullable();
            $table->text('key_takeaway')->nullable();
            $table->string('url_video', 500)->nullable();
            $table->string('duree_affichage', 10)->nullable();
            $table->integer('duree_video_secondes')->nullable();
            $table->integer('ordre');
            $table->enum('status', ['draft', 'published'])->default('published');
            
            $table->index(['module_id', 'ordre']);
            $table->index(['status']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecons');
    }
};
