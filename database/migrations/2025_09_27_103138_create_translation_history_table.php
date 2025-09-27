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
        Schema::create('translation_history', function (Blueprint $table) {
            $table->id();
            $table->text('original_text');
            $table->text('translated_text');
            $table->string('source_language', 10);
            $table->string('target_language', 10);
            $table->string('language_name', 50);
            $table->string('audio_file_path')->nullable();
            $table->string('gender', 10)->default('female');
            $table->decimal('pitch', 5, 2)->default(0.0);
            $table->decimal('speaking_rate', 3, 2)->default(1.0);
            $table->string('session_id', 50)->nullable(); // For grouping related translations
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['target_language', 'created_at']);
            $table->index('session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translation_history');
    }
};
