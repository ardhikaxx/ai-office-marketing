@extends('layouts.app')

@section('title', $report->title)

@section('content')
    <x-page-header
        :title="$report->title"
        :subtitle="'Periode: ' . $report->period_start->format('d M Y') . ' – ' . $report->period_end->format('d M Y') . ' • Proyek: ' . $project->name"
        :simulation="$project->is_demo"
    >
        <a href="{{ route('reports.pdf', $report) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-500">
            <i data-lucide="file-text" class="h-4 w-4"></i>
            Ekspor PDF / Cetak
        </a>
        <a href="{{ route('reports.excel', $report) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500">
            <i data-lucide="file-spreadsheet" class="h-4 w-4"></i>
            Unduh Excel (.xls)
        </a>
        <a href="{{ route('reports.index') }}" class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2 text-xs font-semibold text-slate-200">← Arsip Laporan</a>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Tugas Selesai" :value="$liveSnapshot['tasks_completed'] . '/' . $liveSnapshot['tasks_total']" :subtext="$liveSnapshot['tasks_percent'] . '% selesai'" icon="check-square" accent="blue" />
        <x-stat-card label="Followers IG / TikTok" :value="number_format($liveSnapshot['latest_ig_followers']) . ' / ' . number_format($liveSnapshot['latest_tt_followers'])" subtext="Capaian terbaru" icon="users" accent="violet" />
        <x-stat-card label="Omzet Online & ROAS" :value="'Rp' . number_format($liveSnapshot['total_social_revenue'], 0, ',', '.')" :subtext="'ROAS ' . $liveSnapshot['overall_roas'] . 'x'" icon="trending-up" accent="emerald" />
        <x-stat-card label="Penggunaan Anggaran" :value="'Rp' . number_format($liveSnapshot['budget_realized'], 0, ',', '.')" :subtext="'Dari Rp' . number_format($liveSnapshot['budget_planned_3mo'], 0, ',', '.')" icon="wallet" accent="amber" />
    </div>

    @if($report->ai_narrative)
        <div class="mb-6 rounded-2xl border border-blue-500/35 bg-[#11182C] p-6">
            <h2 class="text-sm font-bold text-blue-300 mb-3 flex items-center gap-2">
                <i data-lucide="sparkles" class="h-4 w-4"></i>
                Narasi Eksekutif & Rekomendasi Strategi (AI Report Generator)
            </h2>
            <div class="whitespace-pre-line text-sm text-slate-200 leading-relaxed">{{ $report->ai_narrative }}</div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
            <h3 class="text-sm font-bold text-white mb-4">Progres 7 Divisi</h3>
            <div class="space-y-3 text-xs">
                @foreach($liveSnapshot['divisions'] as $d)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="font-semibold text-white">{{ $d['code'] }} — {{ $d['name'] }}</span>
                            <span class="font-mono text-blue-300">{{ $d['completed'] }}/{{ $d['total'] }} ({{ $d['percent'] }}%)</span>
                        </div>
                        <div class="h-2 rounded-full bg-[#18233D] overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $d['percent'] }}%; background-color: {{ $d['color_hex'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
            <h3 class="text-sm font-bold text-white mb-4">Grafik Pertumbuhan Followers & Omzet Online</h3>
            <div class="h-64"><canvas id="report-detail-chart"></canvas></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const series = @json($liveSnapshot['kpi_series']);
    new Chart(document.getElementById('report-detail-chart'), {
        type: 'line',
        data: {
            labels: series.labels,
            datasets: [
                { label: 'IG Followers', data: series.ig, borderColor: '#3B82F6', tension: 0.35 },
                { label: 'TikTok Followers', data: series.tt, borderColor: '#8B5CF6', tension: 0.35 },
                { label: 'Omzet Online (Rp)', data: series.revenue, borderColor: '#10B981', tension: 0.35, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#CBD5E1', font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(36,50,83,0.5)' }, ticks: { color: '#94A3B8' } },
                y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#10B981' } },
                x: { grid: { display: false }, ticks: { color: '#94A3B8' } }
            }
        }
    });
</script>
@endpush
