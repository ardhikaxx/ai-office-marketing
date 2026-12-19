<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'title',
        'promo_type',
        'menu_target',
        'normal_price',
        'promo_price',
        'discount_percent',
        'margin_percent',
        'target_segment',
        'channel',
        'quota',
        'start_date',
        'end_date',
        'mechanism',
        'status',
        'estimated_revenue',
        'actual_redemptions',
        'is_simulation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'normal_price' => 'decimal:2',
            'promo_price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'margin_percent' => 'decimal:2',
            'estimated_revenue' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
