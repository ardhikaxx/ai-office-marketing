<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiAgent extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'division_id',
        'name',
        'slug',
        'role_title',
        'tagline',
        'avatar_color',
        'status',
        'is_coordinator',
        'system_instruction',
        'capabilities',
        'quick_actions',
        'current_activity',
        'last_active_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_coordinator' => 'boolean',
            'capabilities' => 'array',
            'quick_actions' => 'array',
            'last_active_at' => 'datetime',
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

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function aiRuns(): HasMany
    {
        return $this->hasMany(AiRun::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'available' => 'Available',
            'working' => 'Working',
            'waiting_approval' => 'Waiting for Approval',
            'offline' => 'Offline',
            default => 'Available',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'available' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'working' => 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35',
            'waiting_approval' => 'bg-dark-khaki-500/20 text-dark-khaki-200 border-dark-khaki-400/40',
            'offline' => 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30',
            default => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        };
    }
}
