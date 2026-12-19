<?php

namespace App\Http\Controllers;

use App\Models\MarketingTarget;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $targets = MarketingTarget::query()
            ->where('project_id', $project->id)
            ->with('division:id,short_name,color_hex')
            ->orderBy('id')
            ->get();

        $filledBaselineCount = $targets->filter(fn (MarketingTarget $t) => $t->hasBaseline())->count();
        $waitingBaselineCount = $targets->count() - $filledBaselineCount;

        return view('targets.index', compact('targets', 'filledBaselineCount', 'waitingBaselineCount', 'project'));
    }

    public function updateAll(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'targets' => ['required', 'array'],
            'targets.*.id' => ['required', 'integer', 'exists:marketing_targets,id'],
            'targets.*.baseline_value' => ['nullable', 'numeric', 'min:0'],
            'targets.*.target_value' => ['nullable', 'numeric', 'min:0'],
            'targets.*.current_value' => ['nullable', 'numeric', 'min:0'],
            'targets.*.pic_name' => ['nullable', 'string', 'max:100'],
            'targets.*.growth_percentage_ref' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'targets.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['targets'] as $row) {
            $target = MarketingTarget::query()
                ->where('project_id', $project->id)
                ->find($row['id']);

            if (! $target) {
                continue;
            }

            $baseline = $row['baseline_value'] !== '' && $row['baseline_value'] !== null ? (float) $row['baseline_value'] : null;
            $growthRef = isset($row['growth_percentage_ref']) && $row['growth_percentage_ref'] !== ''
                ? (float) $row['growth_percentage_ref']
                : ($target->growth_percentage_ref ?? 30.0);

            $targetVal = $row['target_value'] !== '' && $row['target_value'] !== null ? (float) $row['target_value'] : null;
            if ($target->metric_key === 'monthly_revenue' && $baseline !== null) {
                $targetVal = round($baseline * (1 + ($growthRef / 100)), 2);
            }

            $currentVal = $row['current_value'] !== '' && $row['current_value'] !== null ? (float) $row['current_value'] : null;

            $target->update([
                'baseline_value' => $baseline,
                'target_value' => $targetVal,
                'current_value' => $currentVal,
                'pic_name' => $row['pic_name'] ?? $target->pic_name,
                'growth_percentage_ref' => $target->metric_key === 'monthly_revenue' ? $growthRef : $target->growth_percentage_ref,
                'notes' => $row['notes'] ?? null,
                'is_simulation' => false,
            ]);
        }

        return back()->with('success', 'Data Target & Baseline berhasil disimpan dan progres diperbarui.');
    }
}
