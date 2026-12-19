<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ai_agent_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('task_number');
            $table->string('code', 20);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->text('expected_output')->nullable();
            $table->string('frequency', 40)->default('Sekali');
            $table->string('pic_name', 100)->nullable();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('target_week')->default(1);
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 30)->default('belum_mulai');
            $table->string('priority', 20)->default('sedang');
            $table->text('notes')->nullable();
            $table->longText('ai_draft_output')->nullable();
            $table->string('attachment_path', 255)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'task_number']);
            $table->index(['project_id', 'division_id', 'status']);
            $table->index(['project_id', 'target_week']);
            $table->index(['project_id', 'status', 'due_date']);
        });

        Schema::create('task_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ai_agent_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80);
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'task_id']);
        });

        Schema::create('approvals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ai_agent_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('task_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 40)->default('content');
            $table->string('title', 200);
            $table->text('summary')->nullable();
            $table->longText('payload_content');
            $table->json('metadata')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('task_histories');
        Schema::dropIfExists('tasks');
    }
};
