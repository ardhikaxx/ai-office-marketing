<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessMenu extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'category',
        'price',
        'cost_price',
        'description',
        'is_bestseller',
        'is_available',
        'photo_path',
        'is_simulation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'is_bestseller' => 'boolean',
            'is_available' => 'boolean',
            'is_simulation' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function marginPercent(): ?float
    {
        if ($this->cost_price === null || (float) $this->price <= 0) {
            return null;
        }

        return round((((float) $this->price - (float) $this->cost_price) / (float) $this->price) * 100, 1);
    }
}
