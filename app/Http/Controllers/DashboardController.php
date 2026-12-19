<?php

namespace App\Http\Controllers;

use App\Models\AdCampaign;
use App\Models\AiRun;
use App\Models\Approval;
use App\Models\Budget;
use App\Models\Division;
use App\Models\Expense;
use App\Models\MarketingTarget;
use App\Models\Project;
use App\Models\Task;
use App\Models\WeeklyKpi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $divisionFilter = $request->integer('division_id') ?: null;
        $weekFilter = $request->integer('week') ?: null;
        $monthFilter = $request->integer('month') ?: null; // 1 = W1-4, 2 = W5-8, 3 = W9-12
        $dateFrom = $request->string('date_from')->toString() ?: null;
        $dateTo = $request->string('date_to')->toString() ?: null;

        $tasksQuery = Task::query()->where('project_id', $project->id);
        if ($divisionFilter) {
            $tasksQuery->where('division_id', $divisionFilter);
        }
        if ($weekFilter) {
            $tasksQuery->where('target_week', $weekFilter);
        } elseif ($monthFilter) {
            $range = match ($monthFilter) {
                1 => [1, 4],
                2 => [5, 8],
                3 => [9, 12],
                default => [1, 12],
            };
            $tasksQuery->whereBetween('target_week', $range);
        }
        if ($dateFrom) {
            $tasksQuery->whereDate('due_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $tasksQuery->whereDate('due_date', '<=', $dateTo);
        }

        $filteredTasks = $tasksQuery->get();
        $totalTasks = $filteredTasks->count();
        $completedTasks = $filteredTasks->where('status', 'selesai')->count();
        $inProgressTasks = $filteredTasks->where('status', 'proses')->count();
        $blockedTasks = $filteredTasks->where('status', 'terkendala')->count();
        $notStartedTasks = $filteredTasks->where('status', 'belum_mulai')->count();
        $completionPercent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        // 7 Division cards calculated from database
        $divisions = Division::query()
            ->where('project_id', $project->id)
            ->with(['aiAgent', 'aiAgents'])
            ->withCount([
                'tasks as total_tasks' => function ($q) use ($weekFilter, $monthFilter): void {
                    if ($weekFilter) {
                        $q->where('target_week', $weekFilter);
                    } elseif ($monthFilter) {
                        $q->whereBetween('target_week', [($monthFilter - 1) * 4 + 1, $monthFilter * 4]);
                    }
                },
                'tasks as completed_tasks' => function ($q) use ($weekFilter, $monthFilter): void {
                    $q->where('status', 'selesai');
                    if ($weekFilter) {
                        $q->where('target_week', $weekFilter);
                    } elseif ($monthFilter) {
                        $q->whereBetween('target_week', [($monthFilter - 1) * 4 + 1, $monthFilter * 4]);
                    }
                },
                'tasks as in_progress_tasks' => fn ($q) => $q->where('status', 'proses'),
                'tasks as blocked_tasks' => fn ($q) => $q->where('status', 'terkendala'),
                'tasks as not_started_tasks' => fn ($q) => $q->where('status', 'belum_mulai'),
            ])
            ->orderBy('sort_order')
            ->get();

        $weeklyKpis = WeeklyKpi::query()
            ->where('project_id', $project->id)
            ->orderBy('week_number')
            ->get();

        $recentAiRuns = AiRun::query()
            ->where('project_id', $project->id)
            ->with(['aiAgent:id,name,slug,avatar_color', 'user:id,name'])
            ->latest()
            ->limit(6)
            ->get();

        $upcomingDeadlines = Task::query()
            ->where('project_id', $project->id)
            ->whereIn('status', ['belum_mulai', 'proses', 'terkendala'])
            ->whereNotNull('due_date')
            ->with('division:id,short_name,color_hex')
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $pendingApprovals = Approval::query()
            ->where('project_id', $project->id)
            ->where('status', 'pending')
            ->with(['aiAgent:id,name', 'division:id,short_name'])
            ->latest()
            ->limit(5)
            ->get();

        $lowRoasCampaigns = AdCampaign::query()
            ->where('project_id', $project->id)
            ->get()
            ->filter(fn (AdCampaign $c): bool => $c->needsEvaluationAlert());

        $missingBaselines = MarketingTarget::query()
            ->where('project_id', $project->id)
            ->whereNull('baseline_value')
            ->count();

        // Build rule-based contextual AI recommendations from real DB data
        $aiRecommendations = [];
        if ($blockedTasks > 0) {
            $aiRecommendations[] = [
                'agent' => 'Strategist',
                'title' => "Ada {$blockedTasks} tugas berstatus Terkendala",
                'body' => 'Tinjau catatan kendala pada daftar tugas agar jadwal 12 minggu tidak meleset.',
                'url' => route('tasks.index', ['status' => 'terkendala']),
            ];
        }
        if ($pendingApprovals->isNotEmpty()) {
            $aiRecommendations[] = [
                'agent' => 'Approval Center',
                'title' => $pendingApprovals->count().' hasil kerja AI menunggu persetujuan Anda',
                'body' => 'Periksa dan setujui konten, promo, atau usulan anggaran sebelum dijalankan.',
                'url' => route('approvals.index'),
            ];
        }
        if ($lowRoasCampaigns->isNotEmpty()) {
            $aiRecommendations[] = [
                'agent' => 'Ads Specialist',
                'title' => 'Peringatan ROAS di bawah 2x selama >= 7 hari',
                'body' => 'Segera evaluasi materi kreatif atau audiens pada kampanye '.$lowRoasCampaigns->first()->name.'.',
                'url' => route('divisions.show', 'ads-analytics'),
            ];
        }
        if ($missingBaselines > 0) {
            $aiRecommendations[] = [
                'agent' => 'Strategist',
                'title' => "{$missingBaselines} indikator masih Menunggu Data Baseline",
                'body' => 'Lengkapi data baseline awal bisnis agar perhitungan progres 3 bulan akurat.',
                'url' => route('targets.index'),
            ];
        }

        $plannedBudget3Mo = (float) Budget::query()->where('project_id', $project->id)->sum('three_month_amount');
        $realizedExpenses = (float) Expense::query()->where('project_id', $project->id)->sum('amount');

        $chartData = [
            'divisionLabels' => $divisions->pluck('short_name')->values()->all(),
            'divisionPercent' => $divisions->map(fn ($d) => $d->total_tasks > 0 ? round(($d->completed_tasks / $d->total_tasks) * 100, 1) : 0)->values()->all(),
            'divisionColors' => $divisions->pluck('color_hex')->values()->all(),
            'kpiWeeks' => $weeklyKpis->map(fn ($k) => 'M'.$k->week_number)->values()->all(),
            'igFollowers' => $weeklyKpis->pluck('instagram_followers')->values()->all(),
            'ttFollowers' => $weeklyKpis->pluck('tiktok_followers')->values()->all(),
            'socialOrders' => $weeklyKpis->pluck('social_orders')->values()->all(),
            'socialRevenue' => $weeklyKpis->map(fn ($k) => (float) $k->social_revenue)->values()->all(),
            'roasSeries' => $weeklyKpis->map(fn ($k) => $k->roas)->values()->all(),
        ];

        return view('dashboard.index', compact(
            'project',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'blockedTasks',
            'notStartedTasks',
            'completionPercent',
            'divisions',
            'recentAiRuns',
            'upcomingDeadlines',
            'pendingApprovals',
            'aiRecommendations',
            'lowRoasCampaigns',
            'plannedBudget3Mo',
            'realizedExpenses',
            'chartData',
            'divisionFilter',
            'weekFilter',
            'monthFilter',
            'dateFrom',
            'dateTo'
        ));
    }
}
