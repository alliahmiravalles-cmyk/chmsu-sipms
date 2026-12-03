<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_code', 20)->unique()->nullable()->after('id');
            $table->string('short_name')->nullable()->after('name');
            $table->enum('role', ['admin', 'personnel', 'contributor', 'student'])
                ->default('student')
                ->after('password');
            $table->string('department')->nullable()->after('role');
            $table->string('student_or_employee_id', 50)->nullable()->after('department');
            $table->string('avatar_url')->nullable()->after('student_or_employee_id');
            $table->enum('status', ['Active', 'Inactive'])->default('Active')->after('avatar_url');
            $table->timestamp('last_active_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_code',
                'short_name',
                'role',
                'department',
                'student_or_employee_id',
                'avatar_url',
                'status',
                'last_active_at',
            ]);
        });
    }
};
