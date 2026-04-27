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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_entity_id')
                  ->unique()
                  ->constrained('base_entities')
                  ->cascadeOnDelete();
            
            $table->foreignId('quiz_id')
                ->constrained('quizzes', 'id')
                ->cascadeOnDelete();
                
            $table->text('texte');
            $table->enum('type', ['QCM', 'VRAI_FAUX']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
