<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('business_name', 150);
            $table->string('tagline', 200)->nullable();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->string('business_category', 100)->default('Warung Makan');
            $table->string('operating_hours', 150)->nullable();
            $table->text('target_customers')->nullable();
            $table->text('usp')->nullable();
            $table->text('competitor_notes')->nullable();
            $table->string('peak_hours', 120)->nullable();
            $table->string('quiet_hours', 120)->nullable();
            $table->string('instagram_handle', 100)->nullable();
            $table->string('tiktok_handle', 100)->nullable();
            $table->string('facebook_page', 150)->nullable();
            $table->string('google_maps_url', 255)->nullable();
            $table->string('website_url', 255)->nullable();
            $table->string('gofood_url', 255)->nullable();
            $table->string('grabfood_url', 255)->nullable();
            $table->string('shopeefood_url', 255)->nullable();
            $table->json('bio_links')->nullable();
            $table->json('seo_keywords')->nullable();
            $table->json('website_pages')->nullable();
            $table->boolean('is_simulation_data')->default(false);
            $table->timestamps();
        });

        Schema::create('business_menus', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('category', 60)->default('Makanan Utama');
            $table->decimal('price', 12, 2);
            $table->decimal('cost_price', 12, 2)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_available')->default(true);
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'category']);
        });

        Schema::create('marketing_targets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('metric_key', 60);
            $table->string('metric_label', 120);
            $table->string('unit', 30)->default('');
            $table->decimal('baseline_value', 14, 2)->nullable();
            $table->decimal('target_value', 14, 2)->nullable();
            $table->decimal('current_value', 14, 2)->nullable();
            $table->string('pic_name', 100)->nullable();
            $table->decimal('growth_percentage_ref', 6, 2)->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'metric_key']);
        });

        Schema::create('weekly_kpis', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('week_number');
            $table->date('recorded_date')->nullable();
            $table->unsignedInteger('instagram_followers')->default(0);
            $table->unsignedInteger('tiktok_followers')->default(0);
            $table->unsignedInteger('reach')->default(0);
            $table->decimal('engagement_rate', 6, 2)->default(0);
            $table->unsignedInteger('whatsapp_clicks')->default(0);
            $table->unsignedInteger('website_visitors')->default(0);
            $table->unsignedInteger('social_orders')->default(0);
            $table->unsignedInteger('ad_attributed_orders')->default(0);
            $table->decimal('social_revenue', 14, 2)->default(0);
            $table->decimal('total_revenue', 14, 2)->default(0);
            $table->decimal('ad_spend', 14, 2)->default(0);
            $table->decimal('ad_revenue', 14, 2)->default(0);
            $table->unsignedInteger('ad_clicks')->default(0);
            $table->unsignedInteger('ad_impressions')->default(0);
            $table->unsignedInteger('ad_messages')->default(0);
            $table->decimal('google_rating', 3, 2)->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->text('notes')->nullable();
            $table->longText('ai_analysis')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'week_number']);
        });

        Schema::create('website_metrics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('recorded_date');
            $table->unsignedInteger('visitors')->default(0);
            $table->string('traffic_source', 80)->default('Google Search');
            $table->string('popular_page', 150)->default('/menu');
            $table->unsignedInteger('whatsapp_clicks')->default(0);
            $table->unsignedInteger('search_impressions')->default(0);
            $table->unsignedInteger('search_clicks')->default(0);
            $table->boolean('is_simulation')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'recorded_date']);
        });

        Schema::create('ad_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('platform', 40)->default('Meta Ads');
            $table->string('objective', 80)->default('Pesan WhatsApp');
            $table->string('target_location', 120)->default('Radius 3-5 km sekitar warung');
            $table->string('target_age', 40)->default('17-45 tahun');
            $table->string('target_interests', 200)->default('Kuliner, Makanan Pedas, Promo Makanan');
            $table->string('ad_format', 60)->default('Single Image / Reels');
            $table->string('headline', 200)->nullable();
            $table->text('primary_text')->nullable();
            $table->string('cta', 60)->default('Pesan via WhatsApp');
            $table->decimal('budget', 14, 2)->default(0);
            $table->decimal('spend', 14, 2)->default(0);
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedInteger('messages')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->decimal('revenue', 14, 2)->default(0);
            $table->unsignedSmallInteger('days_running')->default(0);
            $table->string('status', 30)->default('draft');
            $table->string('ab_variant', 40)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'platform', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaigns');
        Schema::dropIfExists('website_metrics');
        Schema::dropIfExists('weekly_kpis');
        Schema::dropIfExists('marketing_targets');
        Schema::dropIfExists('business_menus');
        Schema::dropIfExists('business_profiles');
    }
};
