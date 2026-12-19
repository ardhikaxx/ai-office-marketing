<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->text('description')->nullable();
            $table->string('business_category', 100)->default('Kuliner / Warung Makan');
            $table->string('status', 30)->default('active');
            $table->date('start_date')->nullable();
            $table->date('target_end_date')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index(['owner_id', 'status']);
        });

        Schema::create('project_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 30)->default('member');
            $table->json('allowed_divisions')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
        });

        Schema::create('divisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('slug', 100);
            $table->string('name', 120);
            $table->string('short_name', 60);
            $table->text('description')->nullable();
            $table->string('color_hex', 20)->default('#2563EB');
            $table->string('icon', 50)->default('briefcase');
            $table->string('room_label', 80);
            $table->decimal('room_x', 6, 2)->default(0);
            $table->decimal('room_z', 6, 2)->default(0);
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();

            $table->unique(['project_id', 'slug']);
            $table->unique(['project_id', 'code']);
        });

        Schema::create('ai_agents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('slug', 100);
            $table->string('role_title', 120);
            $table->string('tagline', 200)->nullable();
            $table->string('avatar_color', 20)->default('#2563EB');
            $table->string('status', 30)->default('available');
            $table->boolean('is_coordinator')->default(false);
            $table->longText('system_instruction');
            $table->json('capabilities')->nullable();
            $table->json('quick_actions')->nullable();
            $table->string('current_activity', 255)->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'slug']);
            $table->index(['project_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agents');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('project_members');
        Schema::dropIfExists('projects');
    }
};
