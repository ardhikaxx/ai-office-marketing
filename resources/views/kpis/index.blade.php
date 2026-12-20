@extends('layouts.app')

@section('title', 'KPI Tracker & Analytics')

@section('content')
    <x-page-header
        title="KPI Tracker 12 Minggu & AI Analytics"
        subtitle="Input data performa setiap hari Jumat. ROAS, Biaya per Pesanan, Konversi Klik ke Pesanan, dan % Omzet Sosmed dihitung otomatis aman dari pembagian nol."
        :simulation="$project->is_demo"
    >
        <form method="POST" action="{{ route('kpis.ai-analyze') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 transition cursor-pointer">
                <i data-lucide="sparkles" class="h-4 w-4 text-pearl-beige-300"></i>
                Analisis KPI dengan AI
            </button>
        </form>
        <button type="button" onclick="document.getElementById('modal-import-csv').classList.remove('hidden')" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 cursor-pointer transition">
            <i data-lucide="upload" class="h-4 w-4 text-spicy-paprika-400"></i>
            Impor CSV
        </button>
    </x-page-header>

    @include('partials.tabs-data')

    @if(! empty($summary['low_roas_weeks']))
        <div class="mb-5 rounded-2xl border border-rose-500/40 bg-rose-500/10 p-4 flex items-start gap-3">
            <i data-lucide="alert-triangle" class="h-5 w-5 text-rose-400 shrink-0 mt-0.5"></i>
            <div class="text-xs text-rose-200">
                <p class="font-bold text-rose-300">Peringatan Evaluasi Iklan (ROAS &lt; 2x)</p>
                <p class="mt-0.5">Terdeteksi minggu dengan ROAS di bawah 2x (Minggu ke-{{ implode(', ', $summary['low_roas_weeks']) }}). Acuan ROAS sehat minimal 3x — segera evaluasi materi iklan atau target audiens bersama Ads Specialist.</p>
            </div>
        </div>
    @endif

    <!-- Summary Formula Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="ROAS Keseluruhan" :value="$summary['overall_roas'] . 'x'" subtext="Acuan sehat: >= 3.0x" icon="flame" :accent="$summary['overall_roas'] >= 3 ? 'emerald' : 'amber'" />
        <x-stat-card label="Biaya per Pesanan Iklan" :value="'Rp' . number_format($summary['avg_cost_per_order'], 0, ',', '.')" subtext="Biaya Iklan / Pesanan Iklan" icon="badge-percent" accent="blue" />
        <x-stat-card label="Konversi Klik ke Pesanan" :value="$summary['overall_conversion'] . '%'" subtext="Pesanan Sosmed / Klik WA" icon="mouse-pointer-click" accent="violet" />
        <x-stat-card label="Porsi Omzet Sosmed/Online" :value="$summary['social_revenue_share'] . '%'" :subtext="'Rp' . number_format($summary['total_social_revenue'], 0, ',', '.') . ' / Rp' . number_format($summary['total_revenue'], 0, ',', '.')" icon="pie-chart" accent="cyan" />
    </div>

    <!-- AI Analytics Result Box -->
    @if(session('ai_kpi_analysis') || $latestAnalysis)
        <div class="mb-6 rounded-2xl border border-dark-khaki-600/50 bg-dark-khaki-900 p-5">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-pearl-beige-200 flex items-center gap-2">
                    <i data-lucide="bot" class="h-4 w-4 text-spicy-paprika-400"></i>
                    Hasil Analisis AI Analytics Assistant (Ads Specialist)
                </h2>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('ai-kpi-output').innerText)" class="text-xs font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline cursor-pointer">Salin Hasil</button>
            </div>
            <div id="ai-kpi-output" class="whitespace-pre-line text-xs text-charcoal-brown-200 leading-relaxed">{{ session('ai_kpi_analysis') ?: $latestAnalysis }}</div>
        </div>
    @endif

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
            <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Tren Followers & Pesanan Online (12 Minggu)</h3>
            <div class="h-56"><canvas id="kpi-chart-growth"></canvas></div>
        </div>
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
            <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Tren Omzet Online & ROAS Iklan</h3>
            <div class="h-56"><canvas id="kpi-chart-roas"></canvas></div>
        </div>
    </div>

    <!-- 12-Week Matrix Table -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5 flex items-center justify-between">
            <h3 class="text-sm font-bold text-pearl-beige-50">Matriks KPI 12 Minggu (Input Setiap Hari Jumat)</h3>
            <span class="text-[11px] text-grey-olive-400">Klik tombol "Edit M1–M12" pada baris untuk memperbarui angka mingguan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-charcoal-brown-800 bg-charcoal-brown-950 text-[11px] text-grey-olive-400">
                    <tr>
                        <th class="px-3 py-3 sticky left-0 bg-charcoal-brown-950">Minggu</th>
                        <th class="px-3 py-3">IG</th>
                        <th class="px-3 py-3">TikTok</th>
                        <th class="px-3 py-3">Reach</th>
                        <th class="px-3 py-3">ER %</th>
                        <th class="px-3 py-3">Klik WA</th>
                        <th class="px-3 py-3">Web</th>
                        <th class="px-3 py-3">Pesanan</th>
                        <th class="px-3 py-3">Omzet Sosmed</th>
                        <th class="px-3 py-3">Omzet Total</th>
                        <th class="px-3 py-3">Biaya Iklan</th>
                        <th class="px-3 py-3">Omzet Iklan</th>
                        <th class="px-3 py-3 text-spicy-paprika-300">ROAS</th>
                        <th class="px-3 py-3 text-spicy-paprika-300">Biaya/Order</th>
                        <th class="px-3 py-3 text-spicy-paprika-300">Konversi</th>
                        <th class="px-3 py-3 text-spicy-paprika-300">% Sosmed</th>
                        <th class="px-3 py-3 text-right">Input</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-brown-800/75 font-mono">
                    @foreach($kpis as $k)
                        <tr class="hover:bg-charcoal-brown-800/45 {{ $k->hasLowRoasWarning() ? 'bg-rose-500/5' : '' }}">
                            <td class="px-3 py-2.5 font-bold text-pearl-beige-50 sticky left-0 bg-charcoal-brown-900 whitespace-nowrap">
                                M{{ $k->week_number }}
                                <span class="block font-sans text-[10px] font-normal text-grey-olive-400">{{ $k->recorded_date?->format('d/m') }}</span>
                            </td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">{{ number_format($k->instagram_followers) }}</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">{{ number_format($k->tiktok_followers) }}</td>
                            <td class="px-3 py-2.5 text-grey-olive-300">{{ number_format($k->reach) }}</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">{{ $k->engagement_rate }}%</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">{{ number_format($k->whatsapp_clicks) }}</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">{{ number_format($k->website_visitors) }}</td>
                            <td class="px-3 py-2.5 text-emerald-300 font-semibold">{{ number_format($k->social_orders) }}</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">Rp{{ number_format((float) $k->social_revenue, 0, ',', '.') }}</td>
                            <td class="px-3 py-2.5 text-charcoal-brown-200">Rp{{ number_format((float) $k->total_revenue, 0, ',', '.') }}</td>
                            <td class="px-3 py-2.5 text-pearl-beige-300">Rp{{ number_format((float) $k->ad_spend, 0, ',', '.') }}</td>
                            <td class="px-3 py-2.5 text-emerald-300">Rp{{ number_format((float) $k->ad_revenue, 0, ',', '.') }}</td>
                            <td class="px-3 py-2.5 font-bold {{ $k->roas >= 3 ? 'text-emerald-400' : ($k->hasLowRoasWarning() ? 'text-rose-400' : 'text-grey-olive-300') }}">{{ $k->roas }}x</td>
                            <td class="px-3 py-2.5 text-grey-olive-300">Rp{{ number_format($k->cost_per_order, 0, ',', '.') }}</td>
                            <td class="px-3 py-2.5 text-spicy-paprika-300">{{ $k->click_to_order_rate }}%</td>
                            <td class="px-3 py-2.5 text-pearl-beige-300">{{ $k->social_revenue_share }}%</td>
                            <td class="px-3 py-2.5 text-right font-sans">
                                <button type="button" onclick='openKpiModal(@json($k))' class="rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-2.5 py-1 text-[11px] font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">
                                    Edit M{{ $k->week_number }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Weekly KPI Modal -->
    <div id="modal-edit-kpi" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-2xl rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h2 id="kpi-modal-title" class="text-base font-bold text-pearl-beige-50">Input KPI Mingguan</h2>
                <button type="button" onclick="document.getElementById('modal-edit-kpi').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form id="kpi-edit-form" method="POST" action="" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Tanggal (Jumat)</label><input type="date" name="recorded_date" id="f_recorded_date" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Followers Instagram</label><input type="number" min="0" name="instagram_followers" id="f_instagram_followers" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Followers TikTok</label><input type="number" min="0" name="tiktok_followers" id="f_tiktok_followers" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Reach</label><input type="number" min="0" name="reach" id="f_reach" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Engagement Rate (%)</label><input type="number" step="0.01" min="0" max="100" name="engagement_rate" id="f_engagement_rate" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Klik WhatsApp / Link</label><input type="number" min="0" name="whatsapp_clicks" id="f_whatsapp_clicks" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Pengunjung Website</label><input type="number" min="0" name="website_visitors" id="f_website_visitors" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Pesanan Sosmed/Online</label><input type="number" min="0" name="social_orders" id="f_social_orders" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Pesanan dari Iklan</label><input type="number" min="0" name="ad_attributed_orders" id="f_ad_attributed_orders" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Omzet Sosmed/Online (Rp)</label><input type="number" min="0" name="social_revenue" id="f_social_revenue" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Omzet Total Warung (Rp)</label><input type="number" min="0" name="total_revenue" id="f_total_revenue" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Biaya Iklan (Rp)</label><input type="number" min="0" name="ad_spend" id="f_ad_spend" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Omzet dari Iklan (Rp)</label><input type="number" min="0" name="ad_revenue" id="f_ad_revenue" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Rating Google Maps</label><input type="number" step="0.1" min="0" max="5" name="google_rating" id="f_google_rating" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Catatan Evaluasi Minggu Ini</label>
                    <textarea name="notes" id="f_notes" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-edit-kpi').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan KPI Mingguan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CSV Import Modal -->
    <div id="modal-import-csv" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-pearl-beige-50">Impor Data KPI Mingguan (CSV)</h2>
                <button type="button" onclick="document.getElementById('modal-import-csv').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <p class="text-grey-olive-400 mb-3">Header kolom yang didukung: <code class="text-spicy-paprika-300">week_number, instagram_followers, tiktok_followers, reach, engagement_rate, whatsapp_clicks, website_visitors, social_orders, ad_attributed_orders, social_revenue, total_revenue, ad_spend, ad_revenue</code>.</p>
            <form method="POST" action="{{ route('kpis.import-csv') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-import-csv').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Unggah & Impor</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openKpiModal(kpi) {
        document.getElementById('kpi-modal-title').textContent = `Input Data KPI — Minggu ke-${kpi.week_number}`;
        document.getElementById('kpi-edit-form').action = `/kpis/${kpi.week_number}`;
        const fields = ['instagram_followers', 'tiktok_followers', 'reach', 'engagement_rate', 'whatsapp_clicks', 'website_visitors', 'social_orders', 'ad_attributed_orders', 'social_revenue', 'total_revenue', 'ad_spend', 'ad_revenue', 'google_rating', 'notes'];
        fields.forEach(f => {
            const el = document.getElementById('f_' + f);
            if (el) el.value = kpi[f] ?? '';
        });
        document.getElementById('f_recorded_date').value = kpi.recorded_date ? String(kpi.recorded_date).slice(0, 10) : '';
        document.getElementById('modal-edit-kpi').classList.remove('hidden');
    }

    const kpiChart = @json($chartData);
    new Chart(document.getElementById('kpi-chart-growth'), {
        type: 'line',
        data: {
            labels: kpiChart.labels,
            datasets: [
                { label: 'IG Followers', data: kpiChart.ig, borderColor: '#e0561f', tension: 0.35 },
                { label: 'TikTok Followers', data: kpiChart.tiktok, borderColor: '#ada385', tension: 0.35 },
                { label: 'Pesanan Online', data: kpiChart.orders, borderColor: '#b9b979', tension: 0.35, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#d0d0c8', font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(82,82,71,0.45)' }, ticks: { color: '#a19f91' } },
                y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#b9b979' } },
                x: { grid: { display: false }, ticks: { color: '#a19f91' } }
            }
        }
    });

    new Chart(document.getElementById('kpi-chart-roas'), {
        type: 'bar',
        data: {
            labels: kpiChart.labels,
            datasets: [
                { label: 'Omzet Sosmed (Rp)', data: kpiChart.socialRevenue, backgroundColor: 'rgba(224,86,31,0.68)', borderRadius: 5, yAxisID: 'y' },
                { label: 'ROAS (x)', data: kpiChart.roas, type: 'line', borderColor: '#caca9b', borderWidth: 2, tension: 0.3, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#d0d0c8', font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(82,82,71,0.45)' }, ticks: { color: '#a19f91' } },
                y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#caca9b' } },
                x: { grid: { display: false }, ticks: { color: '#a19f91' } }
            }
        }
    });
</script>
@endpush
