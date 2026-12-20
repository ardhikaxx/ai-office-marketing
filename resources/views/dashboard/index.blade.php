@extends('layouts.app')

@section('title', 'Ringkasan Usaha')

@section('content')
    @php
        $hasActiveFilter = $divisionFilter || $weekFilter || $monthFilter || $dateFrom || $dateTo;
    @endphp

    <x-page-header
        :title="'Halo! Ini Ringkasan ' . $project->name"
        subtitle="Pantau progres kerja tim AI dan lakukan aksi cepat harian dengan satu klik."
        :simulation="$project->is_demo"
    >
        <button type="button" onclick="document.getElementById('dashboard-filter-box').classList.toggle('hidden')" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 text-xs font-semibold text-charcoal-brown-200 hover:border-spicy-paprika-500 cursor-pointer transition">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
            Filter {{ $hasActiveFilter ? '(Aktif)' : '' }}
        </button>
        <a href="{{ route('office.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
            <i data-lucide="box" class="h-4 w-4"></i>
            Buka Kantor 3D
        </a>
    </x-page-header>

    <!-- Collapsible Filter Bar (Hidden by default to keep screen uncluttered!) -->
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
                <option value="">Semua (3 Bulan)</option>
                <option value="1" @selected($monthFilter === 1)>Bulan 1 (M1–M4)</option>
                <option value="2" @selected($monthFilter === 2)>Bulan 2 (M5–M8)</option>
                <option value="3" @selected($monthFilter === 3)>Bulan 3 (M9–M12)</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Minggu</label>
            <select name="week" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                <option value="">Semua Minggu</option>
                @for($w = 1; $w <= 12; $w++)
                    <option value="{{ $w }}" @selected($weekFilter === $w)>Minggu {{ $w }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-grey-olive-400 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-spicy-paprika-600 px-3 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Terapkan</button>
            <a href="{{ route('dashboard') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Reset</a>
        </div>
    </form>

    <!-- 1. Friendly Quick Actions for Non-Technical Owners -->
    <div class="mb-6 grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <a href="{{ route('ai-results.index') }}" class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex items-center gap-3.5 hover:border-dark-khaki-500/70 transition">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-dark-khaki-500/15 text-dark-khaki-300">
                <i data-lucide="sparkles" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-pearl-beige-50">Lihat Hasil Kerja AI</p>
                <p class="text-[11px] text-grey-olive-400">Semua draf tugas & konten</p>
            </div>
        </a>
        <a href="{{ route('agents.chat', 'strategist') }}" class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex items-center gap-3.5 hover:border-spicy-paprika-500/60 transition">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-spicy-paprika-500/15 text-spicy-paprika-400">
                <i data-lucide="message-square" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-pearl-beige-50">Tanya Strategist AI</p>
                <p class="text-[11px] text-grey-olive-400">Evaluasi & ide jualan</p>
            </div>
        </a>
        <a href="{{ route('approvals.index') }}" class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex items-center gap-3.5 hover:border-pearl-beige-400/60 transition">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-pearl-beige-500/15 text-pearl-beige-300">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-pearl-beige-50">Cek Persetujuan ({{ $pendingApprovals->count() }})</p>
                <p class="text-[11px] text-grey-olive-400">Setujui hasil kerja AI</p>
            </div>
        </a>
        <a href="{{ route('kpis.index') }}" class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex items-center gap-3.5 hover:border-emerald-500/60 transition">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400">
                <i data-lucide="trending-up" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-pearl-beige-50">Isi Data Mingguan</p>
                <p class="text-[11px] text-grey-olive-400">Catat omzet & followers</p>
            </div>
        </a>
    </div>

    <!-- 2. Only 4 Essential Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Progres 93 Tugas" :value="$completedTasks . '/' . $totalTasks" :subtext="$completionPercent . '% selesai • ' . $inProgressTasks . ' proses'" icon="check-circle-2" accent="blue" />
        <x-stat-card label="Menunggu Persetujuan" :value="$pendingApprovals->count()" subtext="Konten, promo & anggaran" icon="shield-check" accent="amber" />
        <x-stat-card label="Tugas Terkendala" :value="$blockedTasks" :subtext="$notStartedTasks . ' tugas belum dimulai'" icon="alert-triangle" :accent="$blockedTasks > 0 ? 'rose' : 'emerald'" />
        <x-stat-card label="Terpakai dari Anggaran" :value="'Rp' . number_format($realizedExpenses, 0, ',', '.')" :subtext="'Rencana 3 bln: Rp' . number_format($plannedBudget3Mo, 0, ',', '.')" icon="wallet" accent="emerald" />
    </div>

    <!-- 3. Clean 2-Column Main Workspace (Less Crowded, More Breathable) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Column (8 cols): 7 Divisions Progress + 2 Clear Charts -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Breathable 7 Division List -->
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-sm font-bold text-pearl-beige-50">Progres 7 Tim AI Divisi</h2>
                        <p class="text-xs text-grey-olive-400">Klik "Chat AI" untuk langsung memberi tugas atau "Buka" untuk masuk ruangannya.</p>
                    </div>
                    <a href="{{ route('agents.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-charcoal-brown-800/75">
                    @foreach($divisions as $div)
                        @php $divPct = $div->total_tasks > 0 ? round(($div->completed_tasks / $div->total_tasks) * 100, 1) : 0; @endphp
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center gap-3">
                            <div class="flex items-center gap-3 sm:w-56 shrink-0">
                                <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-pearl-beige-50 truncate">
                                        {{ $div->aiAgent?->name ?? $div->short_name }}
                                        @if($div->aiAgents->count() > 1)
                                            <span class="ml-1 rounded-full bg-spicy-paprika-500/20 px-1.5 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">+{{ $div->aiAgents->count() - 1 }} AI</span>
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-grey-olive-400 truncate">{{ $div->short_name }} ({{ $div->aiAgents->count() }} agent)</p>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between text-[11px] mb-1">
                                    <span class="text-grey-olive-400">{{ $div->completed_tasks }} dari {{ $div->total_tasks }} tugas selesai</span>
                                    <span class="font-mono font-semibold text-pearl-beige-50">{{ $divPct }}%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-charcoal-brown-800 overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $divPct }}%; background-color: {{ $div->color_hex }}"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('divisions.show', $div->slug) }}" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1.5 text-[11px] font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Buka</a>
                                @if($div->aiAgent)
                                    <a href="{{ route('agents.chat', $div->aiAgent->slug) }}" class="rounded-lg bg-spicy-paprika-500/15 border border-spicy-paprika-500/40 px-2.5 py-1.5 text-[11px] font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white transition">Chat AI</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 2 Clean Charts (More Space, Less Noise) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-1">Pertumbuhan Followers</h3>
                    <p class="text-[11px] text-grey-olive-400 mb-3">Instagram & TikTok (Minggu 1–12)</p>
                    <div class="h-52"><canvas id="chart-followers-growth"></canvas></div>
                </div>
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-1">Pesanan & Omzet Online</h3>
                    <p class="text-[11px] text-grey-olive-400 mb-3">Perkembangan penjualan media sosial</p>
                    <div class="h-52"><canvas id="chart-orders-revenue"></canvas></div>
                </div>
            </div>
        </div>

        <!-- Right Column (4 cols): Unified "Perlu Perhatian Anda" Inbox -->
        <div class="lg:col-span-4 space-y-5">
            <!-- Pending Approvals -->
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Perlu Persetujuan Anda</h3>
                    <a href="{{ route('approvals.index') }}" class="text-xs font-medium text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline">Semua</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($pendingApprovals->take(3) as $app)
                        <a href="{{ route('approvals.index') }}" class="block rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 hover:border-pearl-beige-400/50 transition">
                            <p class="text-xs font-semibold text-pearl-beige-50">{{ $app->title }}</p>
                            <p class="mt-1 text-[11px] text-pearl-beige-300">{{ $app->aiAgent?->name ?? 'AI Agent' }} • Klik untuk tinjau</p>
                        </a>
                    @empty
                        <p class="rounded-xl bg-charcoal-brown-950 p-4 text-center text-xs text-grey-olive-400">Semua usulan sudah ditinjau.</p>
                    @endforelse
                </div>
            </div>

            <!-- Actionable AI Suggestions -->
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Saran Prioritas Hari Ini</h3>
                <div class="space-y-2.5">
                    @forelse($aiRecommendations as $rec)
                        <a href="{{ $rec['url'] }}" class="block rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 hover:border-spicy-paprika-500/50 transition">
                            <p class="text-xs font-semibold text-pearl-beige-50">{{ $rec['title'] }}</p>
                            <p class="mt-0.5 text-[11px] text-grey-olive-400">{{ $rec['body'] }}</p>
                        </a>
                    @empty
                        <p class="rounded-xl bg-charcoal-brown-950 p-4 text-center text-xs text-grey-olive-400">Semua berjalan lancar hari ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Deadlines (Top 4) -->
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Tugas Terdekat</h3>
                    <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline">Lihat 93 Tugas</a>
                </div>
                <div class="space-y-2">
                    @forelse($upcomingDeadlines->take(4) as $t)
                        <a href="{{ route('tasks.show', $t) }}" class="flex items-center justify-between gap-2 rounded-xl border border-charcoal-brown-800/80 bg-charcoal-brown-950 px-3 py-2.5 text-xs hover:border-spicy-paprika-500/50 transition">
                            <span class="truncate text-charcoal-brown-200 font-medium">{{ $t->title }}</span>
                            <span class="shrink-0 font-mono text-[10px] text-spicy-paprika-400">M{{ $t->target_week }}</span>
                        </a>
                    @empty
                        <p class="text-center text-xs text-grey-olive-400 py-3">Semua tugas selesai!</p>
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
