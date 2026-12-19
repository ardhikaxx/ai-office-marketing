<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketingTarget extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'division_id',
        'metric_key',
        'metric_label',
        'unit',
        'baseline_value',
        'target_value',
        'current_value',
        'pic_name',
        'growth_percentage_ref',
        'is_simulation',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'baseline_value' => 'decimal:2',
            'target_value' => 'decimal:2',
            'current_value' => 'decimal:2',
            'growth_percentage_ref' => 'decimal:2',
            'is_simulation' => 'boolean',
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

    public function hasBaseline(): bool
    {
        return $this->baseline_value !== null;
    }

    public function effectiveTarget(): ?float
    {
        if ($this->metric_key === 'monthly_revenue' && $this->baseline_value !== null) {
            $growth = (float) ($this->growth_percentage_ref ?? 30);

            return round((float) $this->baseline_value * (1 + ($growth / 100)), 2);
        }

        return $this->target_value !== null ? (float) $this->target_value : null;
    }

    public function progressPercent(): ?float
    {
        if (! $this->hasBaseline() || $this->current_value === null) {
            return null;
        }

        $target = $this->effectiveTarget();
        if ($target === null || $target <= 0) {
            return null;
        }

        return round(min(100, max(0, ((float) $this->current_value / $target) * 100)), 1);
    }
}
