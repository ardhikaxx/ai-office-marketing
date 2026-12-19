<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Project;
use App\Models\Task;
use App\Services\ProjectBlueprintData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimelineController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $selectedWeek = max(1, min(12, $request->integer('week', 1)));

        $tasksByWeek = Task::query()
            ->where('project_id', $project->id)
            ->with(['division:id,code,name,short_name,color_hex', 'aiAgent:id,name,slug'])
            ->orderBy('task_number')
            ->get()
            ->groupBy('target_week');

        $divisionsByCode = Division::query()
            ->where('project_id', $project->id)
            ->get()
            ->keyBy('code');

        $weeks = collect(ProjectBlueprintData::timelineWeeks())->map(function (array $meta) use ($tasksByWeek, $divisionsByCode): array {
            $items = $tasksByWeek->get($meta['week'], collect());
            $total = $items->count();
            $done = $items->where('status', 'selesai')->count();
            $inProgress = $items->where('status', 'proses')->count();
            $blocked = $items->where('status', 'terkendala')->count();

            $meta['total_tasks'] = $total;
            $meta['completed_tasks'] = $done;
            $meta['in_progress_tasks'] = $inProgress;
            $meta['blocked_tasks'] = $blocked;
            $meta['percent'] = $total > 0 ? round(($done / $total) * 100, 1) : 0;
            $meta['divisions'] = collect($meta['focus_divisions'])
                ->map(fn (string $code) => $divisionsByCode->get($code))
                ->filter()
                ->values();
            $meta['tasks'] = $items;

            return $meta;
        });

        $activeWeekData = $weeks->firstWhere('week', $selectedWeek) ?? $weeks->first();

        return view('timeline.index', compact('weeks', 'selectedWeek', 'activeWeekData', 'project'));
    }
}
