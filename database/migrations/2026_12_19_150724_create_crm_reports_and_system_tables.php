<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('promo_type', 60)->default('Happy Hour');
            $table->string('menu_target', 180)->nullable();
            $table->decimal('normal_price', 12, 2)->nullable();
            $table->decimal('promo_price', 12, 2)->nullable();
            $table->decimal('discount_percent', 5, 2)->nullable();
            $table->decimal('margin_percent', 5, 2)->nullable();
            $table->string('target_segment', 150)->nullable();
            $table->string('channel', 100)->default('Dine-in & WhatsApp');
            $table->unsignedInteger('quota')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('mechanism')->nullable();
            $table->string('status', 30)->default('draft');
            $table->decimal('estimated_revenue', 14, 2)->nullable();
            $table->unsignedInteger('actual_redemptions')->default(0);
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'status']);
        });

        Schema::create('partners', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('category', 60)->default('Food Blogger');
            $table->string('contact_info', 150)->nullable();
            $table->string('social_handle', 120)->nullable();
            $table->unsignedInteger('followers_count')->nullable();
            $table->string('status', 30)->default('prospek');
            $table->text('offer_details')->nullable();
            $table->decimal('collaboration_cost', 14, 2)->default(0);
            $table->decimal('estimated_revenue', 14, 2)->nullable();
            $table->text('result_notes')->nullable();
            $table->longText('outreach_message')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'category', 'status']);
        });

        Schema::create('customer_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('whatsapp', 40)->nullable();
            $table->string('instagram_handle', 100)->nullable();
            $table->string('segment', 30)->default('reguler');
            $table->unsignedInteger('total_orders')->default(0);
            $table->unsignedTinyInteger('loyalty_stamps')->default(0);
            $table->decimal('total_spent', 14, 2)->default(0);
            $table->date('last_order_date')->nullable();
            $table->unsignedTinyInteger('review_rating')->nullable();
            $table->text('review_text')->nullable();
            $table->string('ugc_link', 255)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'segment']);
            $table->index(['project_id', 'last_order_date']);
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_record_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_code', 40)->nullable();
            $table->string('customer_name', 150);
            $table->text('menu_items');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('total_amount', 14, 2);
            $table->date('order_date');
            $table->string('source', 40)->default('WhatsApp');
            $table->string('status', 30)->default('baru');
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'order_date', 'source']);
            $table->index(['project_id', 'status']);
        });

        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 200);
            $table->string('period_type', 40)->default('mingguan');
            $table->date('period_start');
            $table->date('period_end');
            $table->json('summary_data')->nullable();
            $table->longText('ai_narrative')->nullable();
            $table->string('status', 30)->default('final');
            $table->timestamps();

            $table->index(['project_id', 'period_type']);
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 40)->default('system');
            $table->string('title', 180);
            $table->text('message');
            $table->string('action_url', 255)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('group', 50)->default('general');
            $table->string('key', 100);
            $table->longText('value')->nullable();
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();

            $table->unique(['project_id', 'group', 'key']);
            $table->index(['group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customer_records');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('promotions');
    }
};
