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
        // timestamps() already added in 2026_04_26_194000_create_categories_table
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // nothing to revert
    }
};
