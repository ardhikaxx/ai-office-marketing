<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\Content;
use App\Models\Division;
use App\Models\Project;
use App\Models\Promotion;
use App\Models\Task;
use App\Services\AI\AIManagerService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        $statusFilter = $request->string('status')->toString() ?: 'all';

        $query = Approval::query()
            ->where('project_id', $project->id)
            ->with(['division:id,code,short_name,color_hex', 'aiAgent:id,name,slug', 'requester:id,name', 'reviewer:id,name'])
            ->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $approvals = $query->get();
        $counts = Approval::query()
            ->where('project_id', $project->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('approvals.index', compact('approvals', 'counts', 'statusFilter', 'project'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'type' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:500'],
            'payload_content' => ['required', 'string', 'max:15000'],
            'spawn_coordination_tasks' => ['nullable', 'boolean'],
        ]);

        Approval::query()->create([
            'project_id' => $project->id,
            'requested_by' => $request->user()->id,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'summary' => $validated['summary'] ?? null,
            'payload_content' => $validated['payload_content'],
            'metadata' => $request->boolean('spawn_coordination_tasks') ? ['spawn_coordination_tasks' => true] : null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Usulan berhasil diajukan ke Approval Center.');
    }

    public function approve(Request $request, Approval $approval, NotificationService $notificationService): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($approval->project_id === $project->id, 403);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
            'spawn_tasks' => ['nullable', 'boolean'],
        ]);

        $approval->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'review_notes' => $validated['review_notes'] ?? 'Disetujui oleh '.$request->user()->name,
            'reviewed_at' => now(),
        ]);

        if ($approval->aiAgent) {
            $approval->aiAgent->update([
                'status' => 'available',
                'current_activity' => 'Usulan "'.$approval->title.'" telah disetujui pemilik',
            ]);
        }

        // Sync linked content or promotion status
        $meta = $approval->metadata ?? [];
        if (! empty($meta['content_id'])) {
            Content::query()->where('project_id', $project->id)->where('id', $meta['content_id'])->update(['status' => 'approved']);
        }
        if (! empty($meta['promotion_id'])) {
            Promotion::query()->where('project_id', $project->id)->where('id', $meta['promotion_id'])->update(['status' => 'active']);
        }

        // Cross-division coordination: spawn follow-up tasks when campaign/promo is approved
        $spawnedCount = 0;
        if ($request->boolean('spawn_tasks') || ! empty($meta['spawn_coordination_tasks'])) {
            $spawnedCount = $this->spawnCoordinatedTasks($project, $approval, $request->user()->id);
        }

        $notificationService->notifyProjectMembers(
            $project,
            'system',
            'Disetujui: '.$approval->title,
            'Usulan telah disetujui oleh '.$request->user()->name.($spawnedCount > 0 ? " dan menghasilkan {$spawnedCount} tugas koordinasi lintas divisi." : '.'),
            route('approvals.index')
        );

        return back()->with('success', 'Usulan disetujui!'.($spawnedCount > 0 ? " {$spawnedCount} tugas lanjutan lintas divisi otomatis dibuat di My Tasks." : ''));
    }

    public function reject(Request $request, Approval $approval): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($approval->project_id === $project->id, 403);

        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:1000'],
        ], [
            'review_notes.required' => 'Tuliskan alasan penolakan singkat agar tim dan AI memahami keputusan Anda.',
        ]);

        $approval->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'review_notes' => $validated['review_notes'],
            'reviewed_at' => now(),
        ]);

        if ($approval->aiAgent) {
            $approval->aiAgent->update(['status' => 'available']);
        }

        return back()->with('warning', 'Usulan ditolak dengan catatan peninjauan.');
    }

    public function requestRevision(Request $request, Approval $approval, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($approval->project_id === $project->id, 403);

        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:1500'],
        ], [
            'review_notes.required' => 'Masukkan catatan revisi untuk dikirim kembali kepada AI Agent.',
        ]);

        $agent = $approval->aiAgent ?? AiAgent::query()->where('project_id', $project->id)->where('is_coordinator', true)->first();

        $revisionPrompt = sprintf(
            "Pengguna meminta REVISI untuk usulan berjudul \"%s\".\n\nIsi sebelumnya:\n%s\n\nCatatan Revisi dari Pemilik Usaha:\n%s\n\nSilakan perbaiki draf di atas sesuai catatan revisi secara lengkap dan siap ditinjau kembali.",
            $approval->title,
            $approval->payload_content,
            $validated['review_notes']
        );

        $revisedText = $approval->payload_content;
        if ($agent) {
            $result = $aiManager->runAgent($project, $agent, $request->user(), $revisionPrompt, [], 'approval_revision');
            if ($result['success']) {
                $revisedText = $result['content'];
            }
            $agent->update(['status' => 'waiting_approval']);
        }

        $approval->update([
            'payload_content' => $revisedText,
            'status' => 'revision_requested',
            'reviewed_by' => $request->user()->id,
            'review_notes' => $validated['review_notes'],
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Catatan revisi dikirim ke '.($agent?->name ?? 'AI Agent').' dan hasil revisi sudah diperbarui untuk ditinjau kembali.');
    }

    private function spawnCoordinatedTasks(Project $project, Approval $approval, int $userId): int
    {
        $targets = [
            ['div' => 'DIV-2', 'prefix' => 'Buat Caption & Konten Kampanye: '],
            ['div' => 'DIV-3', 'prefix' => 'Siapkan Poster & Visual Kampanye: '],
            ['div' => 'DIV-4', 'prefix' => 'Siapkan Template Balasan WA & CS: '],
            ['div' => 'DIV-6', 'prefix' => 'Eksekusi Promo & Evaluasi Penukaran: '],
        ];

        $divisions = Division::query()->where('project_id', $project->id)->with('aiAgent')->get()->keyBy('code');
        $nextNum = ((int) Task::query()->where('project_id', $project->id)->max('task_number')) + 1;
        $created = 0;

        foreach ($targets as $item) {
            $div = $divisions->get($item['div']);
            if (! $div) {
                continue;
            }
            Task::query()->create([
                'project_id' => $project->id,
                'division_id' => $div->id,
                'ai_agent_id' => $div->aiAgent?->id,
                'task_number' => $nextNum,
                'code' => sprintf('T-%03d', $nextNum),
                'title' => mb_strimwidth($item['prefix'].$approval->title, 0, 195, '...'),
                'description' => 'Tugas lanjutan otomatis hasil koordinasi dari persetujuan: '.$approval->title,
                'expected_output' => 'Materi/eksekusi siap pakai sesuai dokumen persetujuan.',
                'frequency' => 'Sekali',
                'pic_name' => $div->aiAgent?->name ?? $div->short_name,
                'assigned_user_id' => $userId,
                'target_week' => 6,
                'start_date' => now()->toDateString(),
                'due_date' => now()->addDays(4)->toDateString(),
                'status' => 'belum_mulai',
                'priority' => 'tinggi',
            ]);
            $nextNum++;
            $created++;
        }

        return $created;
    }
}
