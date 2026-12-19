<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Project;
use App\Models\WeeklyKpi;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KpiController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $kpis = WeeklyKpi::query()
            ->where('project_id', $project->id)
            ->orderBy('week_number')
            ->get();

        $filledKpis = $kpis->filter(fn (WeeklyKpi $k) => $k->instagram_followers > 0 || $k->social_orders > 0 || (float) $k->total_revenue > 0 || (float) $k->ad_spend > 0);
        $totalAdSpend = (float) $kpis->sum('ad_spend');
        $totalAdRevenue = (float) $kpis->sum('ad_revenue');
        $totalAdOrders = (int) $kpis->sum('ad_attributed_orders');
        $totalSocialOrders = (int) $kpis->sum('social_orders');
        $totalWaClicks = (int) $kpis->sum('whatsapp_clicks');
        $totalSocialRev = (float) $kpis->sum('social_revenue');
        $totalRev = (float) $kpis->sum('total_revenue');

        $summary = [
            'filled_weeks' => $filledKpis->count(),
            'total_social_orders' => $totalSocialOrders,
            'total_social_revenue' => $totalSocialRev,
            'total_revenue' => $totalRev,
            'total_ad_spend' => $totalAdSpend,
            'total_ad_revenue' => $totalAdRevenue,
            'overall_roas' => $totalAdSpend > 0 ? round($totalAdRevenue / $totalAdSpend, 2) : 0.0,
            'avg_cost_per_order' => $totalAdOrders > 0 ? round($totalAdSpend / $totalAdOrders, 2) : 0.0,
            'overall_conversion' => $totalWaClicks > 0 ? round(($totalSocialOrders / $totalWaClicks) * 100, 2) : 0.0,
            'social_revenue_share' => $totalRev > 0 ? round(($totalSocialRev / $totalRev) * 100, 2) : 0.0,
            'avg_er' => $filledKpis->count() > 0 ? round((float) $filledKpis->avg('engagement_rate'), 2) : 0.0,
            'low_roas_weeks' => $kpis->filter(fn (WeeklyKpi $k) => $k->hasLowRoasWarning())->pluck('week_number')->all(),
        ];

        $latestAnalysis = $kpis->whereNotNull('ai_analysis')->last()?->ai_analysis;

        $chartData = [
            'labels' => $kpis->map(fn ($k) => 'Minggu '.$k->week_number)->values()->all(),
            'ig' => $kpis->pluck('instagram_followers')->values()->all(),
            'tiktok' => $kpis->pluck('tiktok_followers')->values()->all(),
            'orders' => $kpis->pluck('social_orders')->values()->all(),
            'socialRevenue' => $kpis->map(fn ($k) => (float) $k->social_revenue)->values()->all(),
            'roas' => $kpis->map(fn ($k) => $k->roas)->values()->all(),
        ];

        return view('kpis.index', compact('kpis', 'summary', 'latestAnalysis', 'chartData', 'project'));
    }

    public function updateWeek(Request $request, int $week): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_if($week < 1 || $week > 12, 404);

        $validated = $request->validate([
            'recorded_date' => ['nullable', 'date'],
            'instagram_followers' => ['required', 'integer', 'min:0'],
            'tiktok_followers' => ['required', 'integer', 'min:0'],
            'reach' => ['required', 'integer', 'min:0'],
            'engagement_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'whatsapp_clicks' => ['required', 'integer', 'min:0'],
            'website_visitors' => ['required', 'integer', 'min:0'],
            'social_orders' => ['required', 'integer', 'min:0'],
            'ad_attributed_orders' => ['nullable', 'integer', 'min:0'],
            'social_revenue' => ['required', 'numeric', 'min:0'],
            'total_revenue' => ['required', 'numeric', 'min:0'],
            'ad_spend' => ['required', 'numeric', 'min:0'],
            'ad_revenue' => ['required', 'numeric', 'min:0'],
            'google_rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        WeeklyKpi::query()->updateOrCreate(
            ['project_id' => $project->id, 'week_number' => $week],
            array_merge($validated, [
                'ad_attributed_orders' => (int) ($validated['ad_attributed_orders'] ?? 0),
                'is_simulation' => false,
            ])
        );

        return back()->with('success', "Data KPI Minggu ke-{$week} berhasil disimpan dan metrik otomatis dihitung.");
    }

    public function importCsv(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }
            $data = array_combine($header, $row);
            $week = (int) ($data['week_number'] ?? $data['minggu'] ?? 0);
            if ($week < 1 || $week > 12) {
                continue;
            }

            WeeklyKpi::query()->updateOrCreate(
                ['project_id' => $project->id, 'week_number' => $week],
                [
                    'instagram_followers' => max(0, (int) ($data['instagram_followers'] ?? 0)),
                    'tiktok_followers' => max(0, (int) ($data['tiktok_followers'] ?? 0)),
                    'reach' => max(0, (int) ($data['reach'] ?? 0)),
                    'engagement_rate' => max(0, (float) ($data['engagement_rate'] ?? 0)),
                    'whatsapp_clicks' => max(0, (int) ($data['whatsapp_clicks'] ?? 0)),
                    'website_visitors' => max(0, (int) ($data['website_visitors'] ?? 0)),
                    'social_orders' => max(0, (int) ($data['social_orders'] ?? 0)),
                    'ad_attributed_orders' => max(0, (int) ($data['ad_attributed_orders'] ?? 0)),
                    'social_revenue' => max(0, (float) ($data['social_revenue'] ?? 0)),
                    'total_revenue' => max(0, (float) ($data['total_revenue'] ?? 0)),
                    'ad_spend' => max(0, (float) ($data['ad_spend'] ?? 0)),
                    'ad_revenue' => max(0, (float) ($data['ad_revenue'] ?? 0)),
                    'is_simulation' => false,
                ]
            );
            $imported++;
        }

        fclose($handle);

        return back()->with('success', "Berhasil mengimpor {$imported} minggu data KPI dari file CSV.");
    }

    public function analyzeWithAi(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $agent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('slug', 'ads-specialist')
            ->firstOrFail();

        $prompt = 'Lakukan analisis mendalam terhadap seluruh data KPI mingguan aktual yang tercatat di database proyek ini. Evaluasi tren followers, reach, engagement rate, konversi klik WhatsApp ke pesanan, ROAS (acuan minimal 3x, beri peringatan jika < 2x), dan berikan 4 rekomendasi konkret untuk minggu berikutnya. Jangan mengarang angka yang tidak ada di data.';

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'kpi_analytics');

        $latestKpi = WeeklyKpi::query()
            ->where('project_id', $project->id)
            ->orderByDesc('week_number')
            ->first();

        if ($latestKpi && $result['success']) {
            $latestKpi->update(['ai_analysis' => $result['content']]);
        }

        return back()
            ->with('ai_kpi_analysis', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? 'AI Analytics Assistant selesai menganalisis data KPI Anda!'
                : ($result['error'] ?? 'Gagal menganalisis KPI.'));
    }
}
