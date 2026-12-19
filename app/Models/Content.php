<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Content extends Model
{
    use HasFactory;

    public const PILLARS = [
        'Menu & Produk' => 30,
        'Behind the Scenes' => 20,
        'Promo & Penawaran' => 20,
        'Testimoni & UGC' => 15,
        'Edukasi & Hiburan' => 15,
    ];

    public const PLATFORMS = ['Instagram', 'TikTok', 'Facebook', 'Website', 'WhatsApp'];

    public const TYPES = ['Feed', 'Story', 'Reels', 'TikTok Video', 'Caption', 'Artikel Blog', 'Konten Promosi', 'Visual Brief'];

    public const TONES = [
        'santai' => 'Santai',
        'akrab' => 'Akrab',
        'humoris' => 'Humoris',
        'profesional' => 'Profesional',
        'lokal' => 'Bahasa Lokal',
    ];

    public const STATUSES = [
        'draft' => 'Draft',
        'review' => 'Review',
        'approved' => 'Approved',
        'published' => 'Published',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'division_id',
        'ai_agent_id',
        'user_id',
        'title',
        'platform',
        'content_type',
        'pillar',
        'tone',
        'menu_name',
        'promo_info',
        'target_audience',
        'hook',
        'body',
        'cta',
        'hashtags',
        'status',
        'scheduled_at',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function aiAgent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function calendars(): HasMany
    {
        return $this->hasMany(ContentCalendar::class);
    }
}
