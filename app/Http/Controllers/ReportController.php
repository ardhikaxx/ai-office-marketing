<?php

namespace App\Http\Controllers;

use App\Models\AdCampaign;
use App\Models\AiAgent;
use App\Models\Budget;
use App\Models\Division;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Project;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Task;
use App\Models\WeeklyKpi;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $reports = Report::query()
            ->where('project_id', $project->id)
            ->with('creator:id,name')
            ->latest()
            ->get();

        $liveSnapshot = $this->buildLiveSummary($project);

        return view('reports.index', compact('reports', 'liveSnapshot', 'project'));
    }

    public function generate(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'period_type' => ['required', 'in:mingguan,bulanan,akhir_3_bulan'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'title' => ['nullable', 'string', 'max:200'],
            'with_ai_narrative' => ['nullable', 'boolean'],
        ]);

        $summary = $this->buildLiveSummary($project);
        $periodLabel = match ($validated['period_type']) {
            'mingguan' => 'Laporan Mingguan',
            'bulanan' => 'Laporan Bulanan',
            'akhir_3_bulan' => 'Laporan Akhir 3 Bulan',
        };

        $title = trim((string) (($validated['title'] ?? null) ?: $periodLabel.' — '.$project->name.' ('.now()->format('d M Y').')'));
        $narrative = null;

        if ($request->boolean('with_ai_narrative', true)) {
            $strategist = AiAgent::query()->where('project_id', $project->id)->where('slug', 'strategist')->first();
            if ($strategist) {
                $prompt = sprintf(
                    'Susun narasi %s (%s s/d %s) yang rapi, objektif, dan mudah dipahami pemilik warung makan berdasarkan data aktual database saat ini. Cakup: ringkasan proyek, progres 7 divisi & 93 tugas, capaian KPI & omzet, performa iklan & ROAS, realisasi anggaran, hasil promosi, dan 3 rekomendasi strategi selanjutnya. JANGAN mengarang angka di luar data.',
                    $periodLabel,
                    $validated['period_start'],
                    $validated['period_end']
                );
                $result = $aiManager->runAgent($project, $strategist, $request->user(), $prompt, [], 'report_generator');
                $narrative = $result['content'];
            }
        }

        $report = Report::query()->create([
            'project_id' => $project->id,
            'created_by' => $request->user()->id,
            'title' => $title,
            'period_type' => $validated['period_type'],
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'summary_data' => $summary,
            'ai_narrative' => $narrative,
            'status' => 'final',
        ]);

        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil dibuat berdasarkan data aktual database!');
    }

    public function show(Request $request, Report $report): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($report->project_id === $project->id, 403);

        $liveSnapshot = $this->buildLiveSummary($project);

        return view('reports.show', compact('report', 'liveSnapshot', 'project'));
    }

    public function exportPdf(Request $request, Report $report): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($report->project_id === $project->id, 403);

        $liveSnapshot = $this->buildLiveSummary($project);

        return view('reports.pdf', compact('report', 'liveSnapshot', 'project'));
    }

    /**
     * Export multi-sheet Excel (.xls SpreadsheetML) workbook natively without external dependencies.
     */
    public function exportExcel(Request $request, Report $report): Response
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($report->project_id === $project->id, 403);

        $snapshot = $this->buildLiveSummary($project);
        $kpis = WeeklyKpi::query()->where('project_id', $project->id)->orderBy('week_number')->get();
        $budgets = Budget::query()->where('project_id', $project->id)->withSum('expenses as realized_amount', 'amount')->get();

        $esc = fn (mixed $v): string => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>'."\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';

        // Sheet 1: Ringkasan Proyek & 7 Divisi
        $xml .= '<Worksheet ss:Name="Ringkasan Proyek"><Table>';
        $xml .= '<Row><Cell><Data ss:Type="String">AI OFFICE MARKETING — '.$esc($report->title).'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Proyek</Data></Cell><Cell><Data ss:Type="String">'.$esc($project->name).'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Periode</Data></Cell><Cell><Data ss:Type="String">'.$esc($report->period_start->format('d M Y').' - '.$report->period_end->format('d M Y')).'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Total Tugas</Data></Cell><Cell><Data ss:Type="Number">'.$snapshot['tasks_total'].'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Tugas Selesai</Data></Cell><Cell><Data ss:Type="Number">'.$snapshot['tasks_completed'].'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Persentase Selesai (%)</Data></Cell><Cell><Data ss:Type="Number">'.$snapshot['tasks_percent'].'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Rencana Budget 3 Bulan (Rp)</Data></Cell><Cell><Data ss:Type="Number">'.$snapshot['budget_planned_3mo'].'</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Realisasi Pengeluaran (Rp)</Data></Cell><Cell><Data ss:Type="Number">'.$snapshot['budget_realized'].'</Data></Cell></Row>';
        $xml .= '<Row></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Kode Divisi</Data></Cell><Cell><Data ss:Type="String">Divisi</Data></Cell><Cell><Data ss:Type="String">Total Tugas</Data></Cell><Cell><Data ss:Type="String">Selesai</Data></Cell><Cell><Data ss:Type="String">Persen (%)</Data></Cell></Row>';
        foreach ($snapshot['divisions'] as $div) {
            $xml .= '<Row>'
                .'<Cell><Data ss:Type="String">'.$esc($div['code']).'</Data></Cell>'
                .'<Cell><Data ss:Type="String">'.$esc($div['name']).'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$div['total'].'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$div['completed'].'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$div['percent'].'</Data></Cell>'
                .'</Row>';
        }
        $xml .= '</Table></Worksheet>';

        // Sheet 2: KPI 12 Minggu
        $xml .= '<Worksheet ss:Name="KPI 12 Minggu"><Table>';
        $xml .= '<Row><Cell><Data ss:Type="String">Minggu</Data></Cell><Cell><Data ss:Type="String">IG Followers</Data></Cell><Cell><Data ss:Type="String">TikTok Followers</Data></Cell><Cell><Data ss:Type="String">Reach</Data></Cell><Cell><Data ss:Type="String">ER (%)</Data></Cell><Cell><Data ss:Type="String">Klik WA</Data></Cell><Cell><Data ss:Type="String">Pesanan Online</Data></Cell><Cell><Data ss:Type="String">Omzet Online</Data></Cell><Cell><Data ss:Type="String">Biaya Iklan</Data></Cell><Cell><Data ss:Type="String">Omzet Iklan</Data></Cell><Cell><Data ss:Type="String">ROAS</Data></Cell></Row>';
        foreach ($kpis as $k) {
            $xml .= '<Row>'
                .'<Cell><Data ss:Type="Number">'.$k->week_number.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->instagram_followers.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->tiktok_followers.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->reach.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $k->engagement_rate.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->whatsapp_clicks.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->social_orders.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $k->social_revenue.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $k->ad_spend.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $k->ad_revenue.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$k->roas.'</Data></Cell>'
                .'</Row>';
        }
        $xml .= '</Table></Worksheet>';

        // Sheet 3: Anggaran
        $xml .= '<Worksheet ss:Name="Anggaran & Realisasi"><Table>';
        $xml .= '<Row><Cell><Data ss:Type="String">Kategori</Data></Cell><Cell><Data ss:Type="String">Anggaran / Bulan</Data></Cell><Cell><Data ss:Type="String">Anggaran 3 Bulan</Data></Cell><Cell><Data ss:Type="String">Realisasi</Data></Cell><Cell><Data ss:Type="String">Sisa 3 Bulan</Data></Cell></Row>';
        foreach ($budgets as $b) {
            $real = (float) ($b->realized_amount ?? 0);
            $xml .= '<Row>'
                .'<Cell><Data ss:Type="String">'.$esc($b->category).'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $b->monthly_amount.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.(float) $b->three_month_amount.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.$real.'</Data></Cell>'
                .'<Cell><Data ss:Type="Number">'.((float) $b->three_month_amount - $real).'</Data></Cell>'
                .'</Row>';
        }
        $xml .= '</Table></Worksheet></Workbook>';

        $filename = 'laporan-ai-office-marketing-'.$report->id.'.xls';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLiveSummary(Project $project): array
    {
        $tasks = Task::query()->where('project_id', $project->id)->get();
        $total = $tasks->count();
        $completed = $tasks->where('status', 'selesai')->count();

        $divisions = Division::query()
            ->where('project_id', $project->id)
            ->withCount([
                'tasks as total_tasks',
                'tasks as completed_tasks' => fn ($q) => $q->where('status', 'selesai'),
                'tasks as blocked_tasks' => fn ($q) => $q->where('status', 'terkendala'),
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Division $d): array => [
                'code' => $d->code,
                'name' => $d->name,
                'short_name' => $d->short_name,
                'color_hex' => $d->color_hex,
                'total' => $d->total_tasks,
                'completed' => $d->completed_tasks,
                'blocked' => $d->blocked_tasks,
                'percent' => $d->total_tasks > 0 ? round(($d->completed_tasks / $d->total_tasks) * 100, 1) : 0,
            ])
            ->all();

        $kpis = WeeklyKpi::query()->where('project_id', $project->id)->orderBy('week_number')->get();
        $filledKpis = $kpis->filter(fn ($k) => $k->instagram_followers > 0 || $k->social_orders > 0 || (float) $k->total_revenue > 0);
        $latestKpi = $filledKpis->last();

        $adSpend = (float) $kpis->sum('ad_spend');
        $adRevenue = (float) $kpis->sum('ad_revenue');

        return [
            'tasks_total' => $total,
            'tasks_completed' => $completed,
            'tasks_in_progress' => $tasks->where('status', 'proses')->count(),
            'tasks_blocked' => $tasks->where('status', 'terkendala')->count(),
            'tasks_percent' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
            'divisions' => $divisions,
            'latest_ig_followers' => $latestKpi?->instagram_followers ?? 0,
            'latest_tt_followers' => $latestKpi?->tiktok_followers ?? 0,
            'total_social_orders' => (int) $kpis->sum('social_orders'),
            'total_social_revenue' => (float) $kpis->sum('social_revenue'),
            'total_revenue' => (float) $kpis->sum('total_revenue'),
            'total_ad_spend' => $adSpend,
            'total_ad_revenue' => $adRevenue,
            'overall_roas' => $adSpend > 0 ? round($adRevenue / $adSpend, 2) : 0,
            'budget_planned_3mo' => (float) Budget::query()->where('project_id', $project->id)->sum('three_month_amount'),
            'budget_realized' => (float) Expense::query()->where('project_id', $project->id)->sum('amount'),
            'active_promotions' => Promotion::query()->where('project_id', $project->id)->where('status', 'active')->count(),
            'total_orders_logged' => Order::query()->where('project_id', $project->id)->count(),
            'active_ad_campaigns' => AdCampaign::query()->where('project_id', $project->id)->count(),
            'kpi_series' => [
                'labels' => $kpis->map(fn ($k) => 'M'.$k->week_number)->all(),
                'ig' => $kpis->pluck('instagram_followers')->all(),
                'tt' => $kpis->pluck('tiktok_followers')->all(),
                'revenue' => $kpis->map(fn ($k) => (float) $k->social_revenue)->all(),
            ],
        ];
    }
}
