<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('resource_code', 30)->unique();
            $table->string('name');
            $table->string('category', 100);
            $table->string('file_type', 20)->default('pdf');
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->string('file_size_label', 30)->default('0 KB');
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('uploaded_by_office');
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

            $table->index(['category', 'is_archived']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
