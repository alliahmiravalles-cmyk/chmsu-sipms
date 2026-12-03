<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('feedback_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('publication_id')->nullable()->constrained('publications')->nullOnDelete();
            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('context_title');
            $table->enum('category', ['Clarity', 'Suggestion', 'Access', 'General'])->default('General');
            $table->text('message');
            $table->enum('sentiment', ['Positive', 'Neutral', 'Negative'])->default('Positive');
            $table->enum('status', ['Pending Review', 'Addressed'])->default('Pending Review');
            $table->text('editorial_response')->nullable();
            $table->foreignId('addressed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('addressed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
