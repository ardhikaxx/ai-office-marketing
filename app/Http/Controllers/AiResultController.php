<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\AiRun;
use App\Models\Approval;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiResultController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $agentFilter = $request->integer('agent_id') ?: null;

        $tasksWithAiQuery = Task::query()
            ->where('project_id', $project->id)
            ->whereNotNull('ai_draft_output')
            ->where('ai_draft_output', '!=', '')
            ->with(['division:id,code,short_name,color_hex', 'aiAgent:id,name,slug,avatar_color'])
            ->orderByDesc('updated_at');

        if ($agentFilter) {
            $tasksWithAiQuery->where('ai_agent_id', $agentFilter);
        }

        $tasksWithAi = $tasksWithAiQuery->get();

        $runsQuery = AiRun::query()
            ->where('project_id', $project->id)
            ->where('status', 'completed')
            ->whereNotNull('response_text')
            ->where('response_text', '!=', '')
            ->with(['aiAgent:id,name,slug,avatar_color', 'task:id,code,title,status', 'conversation:id,title'])
            ->latest();

        if ($agentFilter) {
            $runsQuery->where('ai_agent_id', $agentFilter);
        }

        $aiRuns = $runsQuery->paginate(12)->withQueryString();

        $agents = AiAgent::query()
            ->where('project_id', $project->id)
            ->with('division:id,short_name,sort_order')
            ->get()
            ->sortBy(fn (AiAgent $a) => $a->division?->sort_order ?? 99)
            ->values();

        return view('ai-results.index', compact('tasksWithAi', 'aiRuns', 'agents', 'agentFilter', 'project'));
    }

    public function submitTaskToApproval(Request $request, Task $task): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($task->project_id === $project->id, 403);

        if (empty(trim((string) $task->ai_draft_output))) {
            return back()->with('error', 'Tugas ini belum memiliki hasil dari AI.');
        }

        Approval::query()->create([
            'project_id' => $project->id,
            'division_id' => $task->division_id,
            'ai_agent_id' => $task->ai_agent_id,
            'task_id' => $task->id,
            'requested_by' => $request->user()->id,
            'type' => 'task_output',
            'title' => 'Persetujuan Hasil Tugas '.$task->code.': '.$task->title,
            'summary' => 'Hasil kerja AI dari '.($task->aiAgent?->name ?? 'AI Agent').' pada tugas '.$task->code,
            'payload_content' => $task->ai_draft_output,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Hasil AI tugas '.$task->code.' berhasil diajukan ke Persetujuan (Approval Center).');
    }
}
