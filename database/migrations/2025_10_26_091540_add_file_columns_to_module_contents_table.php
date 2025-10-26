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
        Schema::table('module_contents', function (Blueprint $table) {
            $table->string('file_type')->nullable()->after('file_path'); // MIME type
            $table->bigInteger('file_size')->nullable()->after('file_type'); // File size in bytes
            $table->string('original_filename')->nullable()->after('file_size'); // Original filename
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('module_contents', function (Blueprint $table) {
            $table->dropColumn(['file_type', 'file_size', 'original_filename']);
        });
    }
};
