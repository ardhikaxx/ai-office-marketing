<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerRecord extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'whatsapp',
        'instagram_handle',
        'segment',
        'total_orders',
        'loyalty_stamps',
        'total_spent',
        'last_order_date',
        'review_rating',
        'review_text',
        'ugc_link',
        'notes',
        'is_simulation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_spent' => 'decimal:2',
            'last_order_date' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isInactiveOver30Days(): bool
    {
        if (! $this->last_order_date) {
            return false;
        }

        return $this->last_order_date->diffInDays(now()) > 30;
    }

    public function isEligibleForFreeMeal(): bool
    {
        return $this->loyalty_stamps >= 10;
    }
}
