<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partner extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'category',
        'contact_info',
        'social_handle',
        'followers_count',
        'status',
        'offer_details',
        'collaboration_cost',
        'estimated_revenue',
        'result_notes',
        'outreach_message',
        'is_simulation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'collaboration_cost' => 'decimal:2',
            'estimated_revenue' => 'decimal:2',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function estimatedRoiPercent(): ?float
    {
        if ((float) $this->collaboration_cost <= 0 || $this->estimated_revenue === null) {
            return null;
        }

        return round((((float) $this->estimated_revenue - (float) $this->collaboration_cost) / (float) $this->collaboration_cost) * 100, 1);
    }
}
