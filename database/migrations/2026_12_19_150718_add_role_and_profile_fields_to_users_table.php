<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 30)->default('member')->after('password');
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('job_title', 100)->nullable()->after('phone');
            $table->string('avatar_color', 20)->default('#2563EB')->after('job_title');
            $table->string('theme_preference', 20)->default('dark')->after('avatar_color');
            $table->boolean('is_active')->default(true)->after('theme_preference');
            $table->unsignedBigInteger('active_project_id')->nullable()->after('is_active');
            $table->index('role');
            $table->index('active_project_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropIndex(['active_project_id']);
            $table->dropColumn([
                'role',
                'phone',
                'job_title',
                'avatar_color',
                'theme_preference',
                'is_active',
                'active_project_id',
            ]);
        });
    }
};
