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
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
             $table->foreignId('base_entity_id')
                   ->unique()
                   ->constrained('base_entities')
                   ->cascadeOnDelete();

            $table->foreignId('categorie_id')
                   ->nullable()
                   ->constrained('categories', 'id')
                   ->nullOnDelete();

            $table->string('titre');
            $table->text('description')->nullable();
            $table->text('description_detaillee')->nullable();
            $table->text('description_supplementaire')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->enum('niveau', ['DEBUTANT', 'INTERMEDIAIRE', 'AVANCE']);
            $table->string('duree_estimee')->nullable();
            $table->decimal('prix', 10, 2)->default(0);
            $table->string('badge')->default('FREE');
            $table->decimal('rating', 2, 1)->default(4.5);
            $table->integer('review_count')->default(0);
            $table->string('instructor')->nullable();
            $table->string('instructor_role')->nullable();
            $table->string('instructor_avatar_url', 500)->nullable();
            $table->boolean('est_publiee')->default(false);
            $table->boolean('est_featured')->default(false);
            $table->string('meta_titre', 100)->nullable();
            $table->string('meta_description', 255)->nullable();
            
            $table->index(['categorie_id', 'est_publiee']);
            $table->index(['est_featured', 'est_publiee']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
