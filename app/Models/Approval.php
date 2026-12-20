<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'division_id',
        'ai_agent_id',
        'task_id',
        'requested_by',
        'reviewed_by',
        'type',
        'title',
        'summary',
        'payload_content',
        'metadata',
        'status',
        'review_notes',
        'reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'reviewed_at' => 'datetime',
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

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'revision_requested' => 'Perlu Revisi',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'pending' => 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35',
            'approved' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'rejected' => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
            'revision_requested' => 'bg-dark-khaki-500/20 text-dark-khaki-200 border-dark-khaki-400/40',
            default => 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30',
        };
    }
}
