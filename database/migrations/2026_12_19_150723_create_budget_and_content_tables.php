<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 120);
            $table->decimal('monthly_amount', 14, 2)->default(0);
            $table->decimal('three_month_amount', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'division_id']);
        });

        Schema::create('expenses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('expense_date');
            $table->string('category', 120);
            $table->string('description', 255);
            $table->decimal('amount', 14, 2);
            $table->string('payment_method', 50)->nullable();
            $table->string('receipt_path', 255)->nullable();
            $table->string('approval_status', 30)->default('approved');
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'expense_date']);
            $table->index(['project_id', 'budget_id']);
        });

        Schema::create('contents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ai_agent_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 200);
            $table->string('platform', 40)->default('Instagram');
            $table->string('content_type', 50)->default('Feed');
            $table->string('pillar', 60)->default('Menu & Produk');
            $table->string('tone', 40)->default('santai');
            $table->string('menu_name', 150)->nullable();
            $table->string('promo_info', 200)->nullable();
            $table->string('target_audience', 150)->nullable();
            $table->text('hook')->nullable();
            $table->longText('body');
            $table->text('cta')->nullable();
            $table->text('hashtags')->nullable();
            $table->string('status', 30)->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'platform', 'status']);
            $table->index(['project_id', 'pillar']);
        });

        Schema::create('content_calendars', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->date('planned_date');
            $table->string('planned_time', 20)->nullable();
            $table->string('platform', 40)->default('Instagram');
            $table->string('content_type', 50)->default('Feed');
            $table->string('pillar', 60)->default('Menu & Produk');
            $table->string('title', 200);
            $table->text('brief')->nullable();
            $table->string('status', 30)->default('planned');
            $table->timestamps();

            $table->index(['project_id', 'planned_date']);
        });

        Schema::create('media_assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 180);
            $table->string('category', 60)->default('Foto Menu');
            $table->string('file_name', 255);
            $table->string('file_path', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('content_calendars');
        Schema::dropIfExists('contents');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('budgets');
    }
};
