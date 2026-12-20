<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    public const STATUSES = [
        'belum_mulai' => 'Belum Mulai',
        'proses' => 'Proses',
        'selesai' => 'Selesai',
        'terkendala' => 'Terkendala',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'division_id',
        'ai_agent_id',
        'task_number',
        'code',
        'title',
        'description',
        'expected_output',
        'frequency',
        'pic_name',
        'assigned_user_id',
        'target_week',
        'start_date',
        'due_date',
        'status',
        'priority',
        'notes',
        'ai_draft_output',
        'attachment_path',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'task_number' => 'integer',
            'target_week' => 'integer',
            'start_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'datetime',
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

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TaskHistory::class)->latest();
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? 'Belum Mulai';
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'selesai' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'proses' => 'bg-spicy-paprika-500/15 text-spicy-paprika-300 border-spicy-paprika-500/35',
            'terkendala' => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
            default => 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30',
        };
    }
}
