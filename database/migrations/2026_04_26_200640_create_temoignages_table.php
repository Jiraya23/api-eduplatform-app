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
        Schema::create('temoignages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->string('auteur_nom');
            $table->string('auteur_role')->nullable();
            $table->string('auteur_avatar_url', 500)->nullable();
            $table->text('contenu');
            $table->tinyInteger('note')->unsigned();
            $table->foreignId('formation_id')->nullable()
                  ->constrained('formations', 'id')
                  ->nullOnDelete();
                  
            $table->boolean('est_affiche')->default(false);
            $table->timestamp('date_publication')->nullable();
            
            // Validation note 1-5 faite dans FormRequest (check() incompatible MariaDB)
            $table->index(['est_affiche', 'date_publication']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temoignages');
    }
};
