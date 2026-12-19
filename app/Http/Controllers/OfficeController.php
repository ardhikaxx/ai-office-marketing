<?php

namespace App\Http\Controllers;

use App\Models\AiRun;
use App\Models\Division;
use App\Models\Project;
use App\Models\Task;
use App\Services\ActiveProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficeController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        $officePayload = $this->buildOfficePayload($project);

        return view('office.index', [
            'officePayload' => $officePayload,
            'divisions' => $officePayload['divisions_models'],
        ]);
    }

    public function office2d(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        $officePayload = $this->buildOfficePayload($project);

        return view('office.office-2d', [
            'officePayload' => $officePayload,
            'divisions' => $officePayload['divisions_models'],
        ]);
    }

    public function state(Request $request): JsonResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        $payload = $this->buildOfficePayload($project);
        unset($payload['divisions_models']);

        return response()->json($payload);
    }

    public function switchProject(Request $request, ActiveProjectService $activeProjectService): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
        ]);

        $project = Project::query()->findOrFail($validated['project_id']);

        if (! $activeProjectService->switchTo($request->user(), $project)) {
            return back()->with('error', 'Anda tidak memiliki akses ke proyek tersebut.');
        }

        return back()->with('success', 'Berpindah ke proyek aktif: '.$project->name);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildOfficePayload(Project $project): array
    {
        $divisions = Division::query()
            ->where('project_id', $project->id)
            ->with(['aiAgent'])
            ->withCount([
                'tasks as total_tasks',
                'tasks as completed_tasks' => fn ($q) => $q->where('status', 'selesai'),
                'tasks as in_progress_tasks' => fn ($q) => $q->where('status', 'proses'),
                'tasks as blocked_tasks' => fn ($q) => $q->where('status', 'terkendala'),
            ])
            ->orderBy('sort_order')
            ->get();

        $totalTasks = Task::query()->where('project_id', $project->id)->count();
        $completedTasks = Task::query()->where('project_id', $project->id)->where('status', 'selesai')->count();
        $progressPct = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        $rooms = $divisions->map(function (Division $div): array {
            $agent = $div->aiAgent;
            $pct = $div->total_tasks > 0 ? round(($div->completed_tasks / $div->total_tasks) * 100, 1) : 0;

            return [
                'id' => $div->id,
                'code' => $div->code,
                'slug' => $div->slug,
                'name' => $div->name,
                'short_name' => $div->short_name,
                'room_label' => $div->room_label,
                'description' => $div->description,
                'color_hex' => $div->color_hex,
                'icon' => $div->icon,
                'x' => (float) $div->room_x,
                'z' => (float) $div->room_z,
                'division_url' => route('divisions.show', $div->slug),
                'tasks_url' => route('tasks.index', ['division' => $div->id]),
                'stats' => [
                    'total' => $div->total_tasks,
                    'completed' => $div->completed_tasks,
                    'in_progress' => $div->in_progress_tasks,
                    'blocked' => $div->blocked_tasks,
                    'percent' => $pct,
                ],
                'agent' => $agent ? [
                    'id' => $agent->id,
                    'name' => $agent->name,
                    'slug' => $agent->slug,
                    'role_title' => $agent->role_title,
                    'tagline' => $agent->tagline,
                    'avatar_color' => $agent->avatar_color,
                    'status' => $agent->status,
                    'status_label' => $agent->statusLabel(),
                    'is_coordinator' => $agent->is_coordinator,
                    'current_activity' => $agent->current_activity,
                    'capabilities' => $agent->capabilities ?? [],
                    'quick_actions' => $agent->quick_actions ?? [],
                    'chat_url' => route('agents.chat', $agent->slug),
                ] : null,
            ];
        })->values()->all();

        $recentRuns = AiRun::query()
            ->where('project_id', $project->id)
            ->with('aiAgent:id,name')
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (AiRun $r): array => [
                'agent' => $r->aiAgent?->name ?? 'AI Agent',
                'summary' => $r->prompt_summary,
                'status' => $r->status,
                'time' => $r->created_at?->diffForHumans() ?? '',
            ])
            ->all();

        return [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
                'is_demo' => $project->is_demo,
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completedTasks,
                'progress_percent' => $progressPct,
            ],
            'rooms' => $rooms,
            'recent_runs' => $recentRuns,
            'divisions_models' => $divisions,
        ];
    }
}
