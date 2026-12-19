@extends('layouts.app')

@section('title', 'Reports & Export')

@section('content')
    <x-page-header
        title="Laporan & Ekspor (PDF & Excel)"
        subtitle="Buat laporan mingguan, bulanan, atau 3 bulan otomatis dari data database lengkap dengan narasi AI."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-finance')

    <!-- Live Snapshot Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Penyelesaian 93 Tugas" :value="$liveSnapshot['tasks_completed'] . '/' . $liveSnapshot['tasks_total']" :subtext="$liveSnapshot['tasks_percent'] . '% selesai • ' . $liveSnapshot['tasks_blocked'] . ' kendala'" icon="check-square" accent="blue" />
        <x-stat-card label="Followers IG / TikTok" :value="number_format($liveSnapshot['latest_ig_followers']) . ' / ' . number_format($liveSnapshot['latest_tt_followers'])" subtext="Data KPI minggu terbaru" icon="users" accent="violet" />
        <x-stat-card label="Total Omzet Online & ROAS" :value="'Rp' . number_format($liveSnapshot['total_social_revenue'], 0, ',', '.')" :subtext="'ROAS Keseluruhan: ' . $liveSnapshot['overall_roas'] . 'x'" icon="trending-up" accent="emerald" />
        <x-stat-card label="Realisasi vs Budget 3 Bln" :value="'Rp' . number_format($liveSnapshot['budget_realized'], 0, ',', '.')" :subtext="'Dari rencana Rp' . number_format($liveSnapshot['budget_planned_3mo'], 0, ',', '.')" icon="wallet" accent="amber" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Generate New Report Form -->
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-1 flex items-center gap-2">
                <i data-lucide="sparkles" class="h-4 w-4 text-blue-400"></i>
                Buat Laporan Baru + AI Report Generator
            </h2>
            <p class="text-[11px] text-slate-400 mb-4">Seluruh angka ditarik langsung dari database MySQL — Strategist akan menyusun narasi evaluasi dan rekomendasi.</p>

            <form method="POST" action="{{ route('reports.generate') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Jenis Laporan</label>
                    <select name="period_type" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="mingguan">Laporan Mingguan</option>
                        <option value="bulanan">Laporan Bulanan</option>
                        <option value="akhir_3_bulan">Laporan Akhir 3 Bulan (12 Minggu)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Judul Laporan (Opsional)</label>
                    <input type="text" name="title" placeholder="Otomatis sesuai jenis & tanggal" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-slate-300 mb-1">Periode Mulai</label><input type="date" name="period_start" value="{{ now()->subDays(7)->toDateString() }}" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                    <div><label class="block text-slate-300 mb-1">Periode Selesai</label><input type="date" name="period_end" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                </div>
                <label class="flex items-center gap-2 text-slate-300">
                    <input type="checkbox" name="with_ai_narrative" value="1" checked class="rounded border-[#243253] bg-[#0D1426] text-blue-600">
                    Sertakan narasi eksekutif dari Strategist AI
                </label>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">
                    Buat Laporan Sekarang
                </button>
            </form>
        </div>

        <!-- Saved Reports Archive -->
        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5">
                <h3 class="text-sm font-bold text-white">Arsip Laporan Proyek ({{ $reports->count() }})</h3>
            </div>
            <div class="divide-y divide-[#1E2B48]">
                @forelse($reports as $rep)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-[#18233D]/40 text-xs">
                        <div>
                            <span class="rounded bg-blue-500/15 px-2 py-0.5 text-[10px] font-semibold text-blue-300">{{ strtoupper(str_replace('_', ' ', $rep->period_type)) }}</span>
                            <a href="{{ route('reports.show', $rep) }}" class="mt-1 block text-sm font-bold text-white hover:text-blue-300">{{ $rep->title }}</a>
                            <p class="text-[11px] text-slate-400">Periode: {{ $rep->period_start->format('d M Y') }} – {{ $rep->period_end->format('d M Y') }} • Dibuat {{ $rep->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('reports.show', $rep) }}" class="rounded-lg bg-blue-600 px-3 py-1.5 font-semibold text-white hover:bg-blue-500">Buka</a>
                            <a href="{{ route('reports.pdf', $rep) }}" target="_blank" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 font-semibold text-rose-300 hover:bg-rose-500/20">PDF</a>
                            <a href="{{ route('reports.excel', $rep) }}" class="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-1.5 font-semibold text-emerald-300 hover:bg-emerald-500/20">Excel</a>
                        </div>
                    </div>
                @empty
                    <div class="p-6"><x-empty-state icon="file-bar-chart" title="Belum ada laporan tersimpan" description="Buat laporan mingguan, bulanan, atau 3 bulan menggunakan formulir di sebelah kiri." /></div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
