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
        Schema::table('translation_history', function (Blueprint $table) {
            // Add full-text search index for better text searching
            $table->fullText(['original_text', 'translated_text'], 'text_search_index');
            
            // Add index for text length to help with pagination of large texts
            $table->index('created_at', 'created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('translation_history', function (Blueprint $table) {
            $table->dropIndex('text_search_index');
            $table->dropIndex('created_at_index');
        });
    }
};
