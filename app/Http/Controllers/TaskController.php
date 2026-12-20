<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskHistory;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = Task::query()
            ->where('project_id', $project->id)
            ->with(['division:id,code,name,short_name,color_hex', 'aiAgent:id,name,slug']);

        if ($search = trim($request->string('search')->toString())) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($divisionId = $request->integer('division')) {
            $query->where('division_id', $divisionId);
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($week = $request->integer('week')) {
            $query->where('target_week', $week);
        }

        if ($frequency = $request->string('frequency')->toString()) {
            $query->where('frequency', $frequency);
        }

        if ($request->boolean('has_ai')) {
            $query->whereNotNull('ai_draft_output')->where('ai_draft_output', '!=', '');
        }

        $tasks = $query->orderBy('task_number')->paginate(25)->withQueryString();
        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();

        $allCounts = Task::query()->where('project_id', $project->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'total' => $allCounts->sum(),
            'selesai' => (int) ($allCounts['selesai'] ?? 0),
            'proses' => (int) ($allCounts['proses'] ?? 0),
            'terkendala' => (int) ($allCounts['terkendala'] ?? 0),
            'belum_mulai' => (int) ($allCounts['belum_mulai'] ?? 0),
        ];
        $summary['percent'] = $summary['total'] > 0 ? round(($summary['selesai'] / $summary['total']) * 100, 1) : 0;
        $summary['with_ai_result'] = Task::query()
            ->where('project_id', $project->id)
            ->whereNotNull('ai_draft_output')
            ->where('ai_draft_output', '!=', '')
            ->count();

        return view('tasks.index', compact('tasks', 'divisions', 'summary'));
    }

    public function board(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = Task::query()
            ->where('project_id', $project->id)
            ->with(['division:id,code,short_name,color_hex', 'aiAgent:id,name,slug']);

        if ($divisionId = $request->integer('division')) {
            $query->where('division_id', $divisionId);
        }
        if ($week = $request->integer('week')) {
            $query->where('target_week', $week);
        }

        $tasks = $query->orderBy('task_number')->get();
        $columns = [
            'belum_mulai' => ['label' => 'Belum Mulai', 'color' => 'border-grey-olive-500/40', 'items' => $tasks->where('status', 'belum_mulai')->values()],
            'proses' => ['label' => 'Proses', 'color' => 'border-spicy-paprika-500/45', 'items' => $tasks->where('status', 'proses')->values()],
            'terkendala' => ['label' => 'Terkendala', 'color' => 'border-rose-500/40', 'items' => $tasks->where('status', 'terkendala')->values()],
            'selesai' => ['label' => 'Selesai', 'color' => 'border-emerald-500/40', 'items' => $tasks->where('status', 'selesai')->values()],
        ];

        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();

        return view('tasks.board', compact('columns', 'divisions'));
    }

    public function show(Request $request, Task $task): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($task->project_id === $project->id, 403);

        $task->load(['division.aiAgents', 'aiAgent', 'histories.user', 'histories.aiAgent']);
        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();
        $divisionAgents = $task->division?->aiAgents ?? collect();

        return view('tasks.show', compact('task', 'divisions', 'divisionAgents'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'division_id' => ['required', 'integer', 'exists:divisions,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'expected_output' => ['nullable', 'string', 'max:1000'],
            'frequency' => ['required', 'in:Sekali,Harian,Mingguan,Bulanan,Berkala'],
            'target_week' => ['required', 'integer', 'min:1', 'max:12'],
            'pic_name' => ['nullable', 'string', 'max:100'],
            'priority' => ['required', 'in:rendah,sedang,tinggi'],
            'due_date' => ['nullable', 'date'],
        ]);

        $division = Division::query()->where('project_id', $project->id)->with('aiAgent')->findOrFail($validated['division_id']);
        $nextNumber = ((int) Task::query()->where('project_id', $project->id)->max('task_number')) + 1;

        $task = Task::query()->create([
            'project_id' => $project->id,
            'division_id' => $division->id,
            'ai_agent_id' => $division->aiAgent?->id,
            'task_number' => $nextNumber,
            'code' => sprintf('T-%03d', $nextNumber),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'expected_output' => $validated['expected_output'] ?? null,
            'frequency' => $validated['frequency'],
            'pic_name' => ($validated['pic_name'] ?? null) ?: ($division->aiAgent?->name ?? 'Tim'),
            'assigned_user_id' => $request->user()->id,
            'target_week' => $validated['target_week'],
            'start_date' => now()->toDateString(),
            'due_date' => $validated['due_date'] ?? now()->addDays(5)->toDateString(),
            'status' => 'belum_mulai',
            'priority' => $validated['priority'],
        ]);

        TaskHistory::query()->create([
            'project_id' => $project->id,
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'action' => 'created',
            'new_status' => 'belum_mulai',
            'note' => 'Tugas baru ditambahkan oleh '.$request->user()->name,
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'Tugas '.$task->code.' berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task, NotificationService $notificationService): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($task->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:belum_mulai,proses,selesai,terkendala'],
            'priority' => ['nullable', 'in:rendah,sedang,tinggi'],
            'ai_agent_id' => ['nullable', 'integer', 'exists:ai_agents,id'],
            'pic_name' => ['nullable', 'string', 'max:100'],
            'target_week' => ['nullable', 'integer', 'min:1', 'max:12'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'ai_draft_output' => ['nullable', 'string', 'max:10000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt', 'max:5120'],
        ]);

        $oldStatus = $task->status;
        $attachmentPath = $task->attachment_path;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('task-deliverables/'.$project->id, 'public');
        }

        $assignedAgentId = $task->ai_agent_id;
        if (! empty($validated['ai_agent_id'])) {
            $validAgent = $project->aiAgents()->find($validated['ai_agent_id']);
            if ($validAgent) {
                $assignedAgentId = $validAgent->id;
            }
        }

        $task->update([
            'status' => $validated['status'],
            'priority' => $validated['priority'] ?? $task->priority,
            'ai_agent_id' => $assignedAgentId,
            'pic_name' => $validated['pic_name'] ?? $task->pic_name,
            'target_week' => $validated['target_week'] ?? $task->target_week,
            'due_date' => $validated['due_date'] ?? $task->due_date,
            'notes' => $validated['notes'] ?? $task->notes,
            'ai_draft_output' => array_key_exists('ai_draft_output', $validated) ? $validated['ai_draft_output'] : $task->ai_draft_output,
            'attachment_path' => $attachmentPath,
            'completed_at' => $validated['status'] === 'selesai' ? ($task->completed_at ?? now()) : null,
        ]);

        TaskHistory::query()->create([
            'project_id' => $project->id,
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'action' => $oldStatus !== $task->status ? 'status_changed' : 'updated',
            'old_status' => $oldStatus,
            'new_status' => $task->status,
            'note' => ($validated['notes'] ?? null) ?: 'Pembaruan detail tugas oleh '.$request->user()->name,
        ]);

        if ($task->status === 'terkendala' && $oldStatus !== 'terkendala') {
            $notificationService->notifyProjectMembers(
                $project,
                'task_blocked',
                'Tugas Terkendala: '.$task->code,
                $task->title.' ditandai Terkendala oleh '.$request->user()->name.'.',
                route('tasks.show', $task)
            );
        }

        logger()->info('Task updated', ['task_id' => $task->id, 'old_status' => $oldStatus, 'new_status' => $task->status, 'user_id' => $request->user()->id]);

        return back()->with('success', 'Tugas '.$task->code.' berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Task $task, NotificationService $notificationService): JsonResponse|RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($task->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:belum_mulai,proses,selesai,terkendala'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $task->status;
        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'selesai' ? now() : null,
        ]);

        TaskHistory::query()->create([
            'project_id' => $project->id,
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'action' => 'status_changed',
            'old_status' => $oldStatus,
            'new_status' => $task->status,
            'note' => $validated['note'] ?? ('Status diubah menjadi '.$task->statusLabel()),
        ]);

        if ($task->status === 'terkendala' && $oldStatus !== 'terkendala') {
            $notificationService->notifyProjectMembers(
                $project,
                'task_blocked',
                'Tugas Terkendala: '.$task->code,
                $task->title.' membutuhkan penanganan kendala.',
                route('tasks.show', $task)
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $task->status,
                'status_label' => $task->statusLabel(),
            ]);
        }

        return back()->with('success', 'Status '.$task->code.' diubah ke '.$task->statusLabel().'.');
    }
}
