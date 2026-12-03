<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('pub_code', 30)->unique();
            $table->string('title');
            $table->string('category', 100);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_display');
            $table->text('summary');
            $table->longText('content')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', [
                'Draft',
                'Pending Approval',
                'Published',
                'Rejected',
                'Archived',
            ])->default('Draft');
            $table->boolean('featured')->default(false);
            $table->decimal('similarity_index', 5, 2)->default(0.00);
            $table->boolean('dean_verified')->default(true);
            $table->decimal('readership_score', 4, 2)->default(8.00);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
