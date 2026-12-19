<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdCampaign extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'platform',
        'objective',
        'target_location',
        'target_age',
        'target_interests',
        'ad_format',
        'headline',
        'primary_text',
        'cta',
        'budget',
        'spend',
        'impressions',
        'clicks',
        'messages',
        'orders_count',
        'revenue',
        'days_running',
        'status',
        'ab_variant',
        'start_date',
        'end_date',
        'is_simulation',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'spend' => 'decimal:2',
            'revenue' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getCtrAttribute(): float
    {
        if ($this->impressions <= 0) {
            return 0.0;
        }

        return round(($this->clicks / $this->impressions) * 100, 2);
    }

    public function getCpcAttribute(): float
    {
        if ($this->clicks <= 0) {
            return 0.0;
        }

        return round((float) $this->spend / $this->clicks, 2);
    }

    public function getCpmAttribute(): float
    {
        if ($this->impressions <= 0) {
            return 0.0;
        }

        return round(((float) $this->spend / $this->impressions) * 1000, 2);
    }

    public function getCostPerMessageAttribute(): float
    {
        if ($this->messages <= 0) {
            return 0.0;
        }

        return round((float) $this->spend / $this->messages, 2);
    }

    public function getRoasAttribute(): float
    {
        if ((float) $this->spend <= 0) {
            return 0.0;
        }

        return round((float) $this->revenue / (float) $this->spend, 2);
    }

    public function needsEvaluationAlert(): bool
    {
        return (float) $this->spend > 0 && $this->days_running >= 7 && $this->roas < 2.0;
    }
}
