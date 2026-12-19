<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyKpi extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'week_number',
        'recorded_date',
        'instagram_followers',
        'tiktok_followers',
        'reach',
        'engagement_rate',
        'whatsapp_clicks',
        'website_visitors',
        'social_orders',
        'ad_attributed_orders',
        'social_revenue',
        'total_revenue',
        'ad_spend',
        'ad_revenue',
        'ad_clicks',
        'ad_impressions',
        'ad_messages',
        'google_rating',
        'is_simulation',
        'notes',
        'ai_analysis',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'week_number' => 'integer',
            'recorded_date' => 'date',
            'engagement_rate' => 'decimal:2',
            'social_revenue' => 'decimal:2',
            'total_revenue' => 'decimal:2',
            'ad_spend' => 'decimal:2',
            'ad_revenue' => 'decimal:2',
            'google_rating' => 'decimal:2',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * ROAS = Omzet dari Iklan / Biaya Iklan
     */
    public function getRoasAttribute(): float
    {
        if ((float) $this->ad_spend <= 0) {
            return 0.0;
        }

        return round((float) $this->ad_revenue / (float) $this->ad_spend, 2);
    }

    /**
     * Biaya per Pesanan = Biaya Iklan / Jumlah Pesanan Diatribusikan ke Iklan
     */
    public function getCostPerOrderAttribute(): float
    {
        if ($this->ad_attributed_orders <= 0) {
            return 0.0;
        }

        return round((float) $this->ad_spend / $this->ad_attributed_orders, 2);
    }

    /**
     * Konversi Klik ke Pesanan = (Jumlah Pesanan / Klik WA atau Link Pesan) * 100%
     */
    public function getClickToOrderRateAttribute(): float
    {
        if ($this->whatsapp_clicks <= 0) {
            return 0.0;
        }

        return round(($this->social_orders / $this->whatsapp_clicks) * 100, 2);
    }

    /**
     * Persentase Omzet dari Media Sosial/Online = (Omzet Sosmed / Omzet Total) * 100%
     */
    public function getSocialRevenueShareAttribute(): float
    {
        if ((float) $this->total_revenue <= 0) {
            return 0.0;
        }

        return round(((float) $this->social_revenue / (float) $this->total_revenue) * 100, 2);
    }

    public function hasLowRoasWarning(): bool
    {
        return (float) $this->ad_spend > 0 && $this->roas < 2.0;
    }
}
