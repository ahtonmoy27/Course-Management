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
        Schema::create('module_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('course_modules')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('content_type', ['text', 'video', 'image', 'document', 'link', 'quiz', 'assignment']);
            $table->longText('content_data')->nullable(); // JSON field for flexible content storage
            $table->string('file_path')->nullable(); // For uploaded files
            $table->string('external_url')->nullable(); // For external links
            $table->integer('sort_order')->default(0);
            $table->integer('estimated_reading_time_minutes')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->json('metadata')->nullable(); // Additional metadata as JSON
            $table->timestamps();

            $table->index(['module_id', 'sort_order']);
            $table->index(['content_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_contents');
    }
};
