<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessProfile extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'business_name',
        'tagline',
        'description',
        'address',
        'whatsapp_number',
        'business_category',
        'operating_hours',
        'target_customers',
        'usp',
        'competitor_notes',
        'peak_hours',
        'quiet_hours',
        'instagram_handle',
        'tiktok_handle',
        'facebook_page',
        'google_maps_url',
        'website_url',
        'gofood_url',
        'grabfood_url',
        'shopeefood_url',
        'bio_links',
        'seo_keywords',
        'website_pages',
        'is_simulation_data',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bio_links' => 'array',
            'seo_keywords' => 'array',
            'website_pages' => 'array',
            'is_simulation_data' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
