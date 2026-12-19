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
            'available' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
            'working' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
            'waiting_approval' => 'bg-violet-500/15 text-violet-300 border-violet-500/30',
            'offline' => 'bg-slate-500/15 text-slate-400 border-slate-500/30',
            default => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
        };
    }
}
