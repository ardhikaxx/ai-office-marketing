<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $report->title }} — PDF Report</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('partials.theme-tokens')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #131311 !important; }
        }
    </style>
</head>
<body class="bg-pearl-beige-50 text-charcoal-brown-950 p-6 sm:p-10 font-sans">
    <div class="mx-auto max-w-4xl bg-white rounded-2xl shadow-lg p-8 sm:p-10 border border-dark-khaki-200">
        <div class="no-print mb-6 flex items-center justify-between rounded-xl bg-charcoal-brown-900 px-4 py-3 text-pearl-beige-50 text-xs">
            <span>Pratinjau Dokumen PDF — Gunakan tombol di kanan untuk menyimpan sebagai PDF atau mencetak.</span>
            <button onclick="window.print()" class="rounded-lg bg-spicy-paprika-600 px-4 py-1.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan PDF / Cetak</button>
        </div>

        <div class="border-b-2 border-charcoal-brown-900 pb-5 mb-6 flex items-start justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-spicy-paprika-600">AI OFFICE MARKETING — YOUR AI-POWERED DIGITAL MARKETING OFFICE</p>
                <h1 class="mt-1 text-2xl font-extrabold text-charcoal-brown-950">{{ $report->title }}</h1>
                <p class="mt-1 text-sm text-grey-olive-600">Proyek: <strong>{{ $project->name }}</strong> • Periode: {{ $report->period_start->format('d M Y') }} – {{ $report->period_end->format('d M Y') }}</p>
            </div>
            <div class="text-right text-xs text-grey-olive-600">
                <p>Dicetak: {{ now()->format('d M Y H:i') }} WIB</p>
                @if($project->is_demo)<p class="font-semibold text-spicy-paprika-600">Data Simulasi Demo</p>@endif
            </div>
        </div>

        <div class="grid grid-cols-4 gap-3 mb-6 text-center">
            <div class="rounded-xl border border-dark-khaki-200 bg-dark-khaki-50/50 p-3">
                <p class="text-[11px] text-grey-olive-600">Progres 93 Tugas</p>
                <p class="mt-1 text-lg font-bold text-charcoal-brown-950">{{ $liveSnapshot['tasks_completed'] }}/{{ $liveSnapshot['tasks_total'] }} ({{ $liveSnapshot['tasks_percent'] }}%)</p>
            </div>
            <div class="rounded-xl border border-dark-khaki-200 bg-dark-khaki-50/50 p-3">
                <p class="text-[11px] text-grey-olive-600">IG / TikTok Followers</p>
                <p class="mt-1 text-lg font-bold text-charcoal-brown-950">{{ number_format($liveSnapshot['latest_ig_followers']) }} / {{ number_format($liveSnapshot['latest_tt_followers']) }}</p>
            </div>
            <div class="rounded-xl border border-dark-khaki-200 bg-dark-khaki-50/50 p-3">
                <p class="text-[11px] text-grey-olive-600">Omzet Online & ROAS</p>
                <p class="mt-1 text-lg font-bold text-emerald-700">Rp{{ number_format($liveSnapshot['total_social_revenue'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-grey-olive-600">ROAS {{ $liveSnapshot['overall_roas'] }}x</p>
            </div>
            <div class="rounded-xl border border-dark-khaki-200 bg-dark-khaki-50/50 p-3">
                <p class="text-[11px] text-grey-olive-600">Realisasi Anggaran</p>
                <p class="mt-1 text-lg font-bold text-charcoal-brown-950">Rp{{ number_format($liveSnapshot['budget_realized'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-grey-olive-600">Rencana Rp{{ number_format($liveSnapshot['budget_planned_3mo'], 0, ',', '.') }}</p>
            </div>
        </div>

        @if($report->ai_narrative)
            <div class="mb-6 rounded-xl bg-pearl-beige-50 border border-dark-khaki-200 p-5">
                <h2 class="text-sm font-bold text-charcoal-brown-950 mb-2">Narasi Eksekutif & Rekomendasi Strategis</h2>
                <div class="whitespace-pre-line text-xs text-charcoal-brown-800 leading-relaxed">{{ $report->ai_narrative }}</div>
            </div>
        @endif

        <h2 class="text-sm font-bold text-charcoal-brown-950 mb-2">Ringkasan Progres 7 Divisi</h2>
        <table class="w-full text-left text-xs border-collapse border border-dark-khaki-200 mb-6">
            <thead class="bg-dark-khaki-100">
                <tr>
                    <th class="border border-dark-khaki-200 px-3 py-2">Kode</th>
                    <th class="border border-dark-khaki-200 px-3 py-2">Divisi</th>
                    <th class="border border-dark-khaki-200 px-3 py-2">Total Tugas</th>
                    <th class="border border-dark-khaki-200 px-3 py-2">Selesai</th>
                    <th class="border border-dark-khaki-200 px-3 py-2">Terkendala</th>
                    <th class="border border-dark-khaki-200 px-3 py-2">Progres</th>
                </tr>
            </thead>
            <tbody>
                @foreach($liveSnapshot['divisions'] as $d)
                    <tr>
                        <td class="border border-dark-khaki-200 px-3 py-2 font-mono">{{ $d['code'] }}</td>
                        <td class="border border-dark-khaki-200 px-3 py-2 font-semibold">{{ $d['name'] }}</td>
                        <td class="border border-dark-khaki-200 px-3 py-2">{{ $d['total'] }}</td>
                        <td class="border border-dark-khaki-200 px-3 py-2">{{ $d['completed'] }}</td>
                        <td class="border border-dark-khaki-200 px-3 py-2">{{ $d['blocked'] }}</td>
                        <td class="border border-dark-khaki-200 px-3 py-2 font-bold">{{ $d['percent'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-[11px] text-grey-olive-600 text-center pt-4 border-t border-dark-khaki-200">
            Dokumen dihasilkan otomatis oleh AI OFFICE MARKETING — Your AI-Powered Digital Marketing Office.
        </p>
    </div>
</body>
</html>
