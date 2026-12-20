@extends('layouts.app')

@section('title', 'Ringkasan Usaha')

@section('content')
    @php
        $hasActiveFilter = $divisionFilter || $weekFilter || $monthFilter || $dateFrom || $dateTo;
    @endphp

    <x-page-header
        :title="$project->name"
        subtitle="Ringkasan progres 7 divisi dan performa mingguan."
        :simulation="$project->is_demo"
    >
        <button type="button" onclick="document.getElementById('dashboard-filter-box').classList.toggle('hidden')" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 text-xs font-semibold text-charcoal-brown-200 hover:border-spicy-paprika-500 cursor-pointer transition">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
            Filter{{ $hasActiveFilter ? ' •' : '' }}
        </button>
        <a href="{{ route('office.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
            <i data-lucide="box" class="h-4 w-4"></i>
            Kantor 3D
        </a>
    </x-page-header>

    <!-- Collapsible Filter Bar -->
    <form id="dashboard-filter-box" method="GET" action="{{ route('dashboard') }}" class="{{ $hasActiveFilter ? '' : 'hidden' }} mb-6 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Divisi</label>
            <select name="division_id" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $d)
                    <option value="{{ $d->id }}" @selected($divisionFilter === $d->id)>{{ $d->short_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Bulan</label>
            <select name="month" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                <option value="">Semua</option>
                <option value="1" @selected($monthFilter === 1)>Bulan 1</option>
                <option value="2" @selected($monthFilter === 2)>Bulan 2</option>
                <option value="3" @selected($monthFilter === 3)>Bulan 3</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Minggu</label>
            <select name="week" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                <option value="">Semua</option>
                @for($w = 1; $w <= 12; $w++)
                    <option value="{{ $w }}" @selected($weekFilter === $w)>Minggu {{ $w }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Dari</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Sampai</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-spicy-paprika-600 px-3 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Terapkan</button>
            <a href="{{ route('dashboard') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Reset</a>
        </div>
    </form>

    <!-- Compact Quick Actions Strip -->
    <div class="mb-5 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('agents.chat', 'strategist') }}" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 font-medium text-pearl-beige-50 hover:border-spicy-paprika-500/60 transition">
            <i data-lucide="message-square" class="h-3.5 w-3.5 text-spicy-paprika-400"></i>
            Tanya Strategist
        </a>
        <a href="{{ route('ai-results.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 font-medium text-pearl-beige-50 hover:border-dark-khaki-500 transition">
            <i data-lucide="sparkles" class="h-3.5 w-3.5 text-dark-khaki-300"></i>
            Hasil AI
        </a>
        <a href="{{ route('approvals.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 font-medium text-pearl-beige-50 hover:border-pearl-beige-400/60 transition">
            <i data-lucide="shield-check" class="h-3.5 w-3.5 text-pearl-beige-300"></i>
            Persetujuan ({{ $pendingApprovals->count() }})
        </a>
        <a href="{{ route('kpis.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 font-medium text-pearl-beige-50 hover:border-emerald-500/60 transition">
            <i data-lucide="trending-up" class="h-3.5 w-3.5 text-emerald-400"></i>
            Isi KPI Mingguan
        </a>
    </div>

    <!-- 4 Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Progres Tugas" :value="$completedTasks . '/' . $totalTasks" :subtext="$completionPercent . '% selesai'" icon="check-circle-2" accent="blue" />
        <x-stat-card label="Menunggu Persetujuan" :value="$pendingApprovals->count()" subtext="Perlu ditinjau" icon="shield-check" accent="amber" />
        <x-stat-card label="Tugas Terkendala" :value="$blockedTasks" :subtext="$inProgressTasks . ' sedang berjalan'" icon="alert-triangle" :accent="$blockedTasks > 0 ? 'rose' : 'emerald'" />
        <x-stat-card label="Anggaran Terpakai" :value="'Rp' . number_format($realizedExpenses, 0, ',', '.')" :subtext="'Dari Rp' . number_format($plannedBudget3Mo, 0, ',', '.')" icon="wallet" accent="emerald" />
    </div>

    <!-- 2-Column Main Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <!-- 7 Divisions Progress -->
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-pearl-beige-50">Progres 7 Divisi</h2>
                    <a href="{{ route('agents.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-charcoal-brown-800/75">
                    @foreach($divisions as $div)
                        @php $divPct = $div->total_tasks > 0 ? round(($div->completed_tasks / $div->total_tasks) * 100, 1) : 0; @endphp
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center gap-3">
                            <div class="flex items-center gap-3 sm:w-52 shrink-0">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-pearl-beige-50 truncate">
                                        {{ $div->aiAgent?->name ?? $div->short_name }}
                                        @if($div->aiAgents->count() > 1)
                                            <span class="font-normal text-grey-olive-400">(+{{ $div->aiAgents->count() - 1 }})</span>
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-grey-olive-400 truncate">{{ $div->short_name }}</p>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between text-[11px] mb-1">
                                    <span class="text-grey-olive-400">{{ $div->completed_tasks }}/{{ $div->total_tasks }}</span>
                                    <span class="font-mono font-semibold text-pearl-beige-50">{{ $divPct }}%</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-charcoal-brown-800 overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $divPct }}%; background-color: {{ $div->color_hex }}"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('divisions.show', $div->slug) }}" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1.5 text-[11px] font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Buka</a>
                                @if($div->aiAgent)
                                    <a href="{{ route('agents.chat', $div->aiAgent->slug) }}" class="rounded-lg bg-spicy-paprika-500/15 border border-spicy-paprika-500/35 px-2.5 py-1.5 text-[11px] font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white transition">Chat</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 2 Charts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Pertumbuhan Followers</h3>
                    <div class="h-52"><canvas id="chart-followers-growth"></canvas></div>
                </div>
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Pesanan & Omzet Online</h3>
                    <div class="h-52"><canvas id="chart-orders-revenue"></canvas></div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="lg:col-span-4 space-y-5">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Perlu Persetujuan</h3>
                    <a href="{{ route('approvals.index') }}" class="text-xs font-medium text-spicy-paprika-400 hover:underline">Semua</a>
                </div>
                <div class="space-y-2">
                    @forelse($pendingApprovals->take(3) as $app)
                        <a href="{{ route('approvals.index') }}" class="block rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 hover:border-pearl-beige-400/50 transition">
                            <p class="text-xs font-semibold text-pearl-beige-50">{{ $app->title }}</p>
                            <p class="mt-0.5 text-[11px] text-pearl-beige-300">{{ $app->aiAgent?->name ?? 'AI Agent' }}</p>
                        </a>
                    @empty
                        <p class="py-3 text-center text-xs text-grey-olive-400">Tidak ada usulan menunggu.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Prioritas Hari Ini</h3>
                <div class="space-y-2">
                    @forelse($aiRecommendations as $rec)
                        <a href="{{ $rec['url'] }}" class="block rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 hover:border-spicy-paprika-500/50 transition">
                            <p class="text-xs font-semibold text-pearl-beige-50">{{ $rec['title'] }}</p>
                            <p class="mt-0.5 text-[11px] text-grey-olive-400 line-clamp-2">{{ $rec['body'] }}</p>
                        </a>
                    @empty
                        <p class="py-3 text-center text-xs text-grey-olive-400">Semua berjalan lancar.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Tugas Terdekat</h3>
                    <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-spicy-paprika-400 hover:underline">Semua</a>
                </div>
                <div class="space-y-2">
                    @forelse($upcomingDeadlines->take(4) as $t)
                        <a href="{{ route('tasks.show', $t) }}" class="flex items-center justify-between gap-2 rounded-xl border border-charcoal-brown-800/80 bg-charcoal-brown-950 px-3 py-2 text-xs hover:border-spicy-paprika-500/50 transition">
                            <span class="truncate text-charcoal-brown-200 font-medium">{{ $t->title }}</span>
                            <span class="shrink-0 font-mono text-[10px] text-spicy-paprika-400">M{{ $t->target_week }}</span>
                        </a>
                    @empty
                        <p class="text-center text-xs text-grey-olive-400 py-3">Semua tugas selesai.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const chartData = @json($chartData);
    const grid = { color: 'rgba(82, 82, 71, 0.45)' };
    const ticks = { color: '#a19f91', font: { size: 11 } };

    new Chart(document.getElementById('chart-followers-growth'), {
        type: 'line',
        data: {
            labels: chartData.kpiWeeks,
            datasets: [
                { label: 'Instagram', data: chartData.igFollowers, borderColor: '#e0561f', backgroundColor: 'rgba(224,86,31,0.14)', tension: 0.35, fill: true },
                { label: 'TikTok', data: chartData.ttFollowers, borderColor: '#caca9b', backgroundColor: 'rgba(202,202,155,0.12)', tension: 0.35, fill: true }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#d0d0c8', boxWidth: 12, font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid, ticks },
                x: { grid: { display: false }, ticks }
            }
        }
    });

    new Chart(document.getElementById('chart-orders-revenue'), {
        type: 'bar',
        data: {
            labels: chartData.kpiWeeks,
            datasets: [
                { label: 'Pesanan', data: chartData.socialOrders, backgroundColor: '#a7a758', borderRadius: 6, yAxisID: 'y' },
                { label: 'Omzet Online (Rp)', data: chartData.socialRevenue, type: 'line', borderColor: '#e7774b', tension: 0.35, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#d0d0c8', boxWidth: 12, font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, position: 'left', grid, ticks },
                y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks },
                x: { grid: { display: false }, ticks }
            }
        }
    });
</script>
@endpush
