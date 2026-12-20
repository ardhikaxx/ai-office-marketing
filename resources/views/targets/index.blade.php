@extends('layouts.app')

@section('title', 'Target & Baseline')

@section('content')
    <x-page-header
        title="Target 3 Bulan & Baseline Minggu Pertama"
        subtitle="Masukkan kondisi awal (baseline) bisnis Anda pada Minggu ke-1. Target omzet bulanan dihitung otomatis naik 30% dari baseline. Indikator tanpa baseline menampilkan status Menunggu Data Baseline."
        :simulation="$project->is_demo"
    >
        <a href="{{ route('agents.chat', 'strategist') }}" class="inline-flex items-center gap-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 transition">
            <i data-lucide="sparkles" class="h-4 w-4 text-pearl-beige-300"></i>
            Konsultasi Target ke Strategist
        </a>
    </x-page-header>

    @include('partials.tabs-data')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total Indikator Utama" :value="$targets->count()" subtext="Sesuai Framework 3 Bulan" icon="target" accent="blue" />
        <x-stat-card label="Baseline Terisi" :value="$filledBaselineCount" subtext="Progres dihitung otomatis" icon="check-circle-2" accent="emerald" />
        <x-stat-card label="Menunggu Data Baseline" :value="$waitingBaselineCount" subtext="Belum menampilkan % menyesatkan" icon="hourglass" accent="amber" />
    </div>

    <form method="POST" action="{{ route('targets.update') }}" class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        @csrf
        @method('PUT')

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-charcoal-brown-800 bg-charcoal-brown-950 text-[11px] font-semibold text-grey-olive-400">
                    <tr>
                        <th class="px-4 py-3">Indikator & PIC</th>
                        <th class="px-4 py-3">Baseline Minggu 1</th>
                        <th class="px-4 py-3">Target 3 Bulan</th>
                        <th class="px-4 py-3">Capaian Saat Ini</th>
                        <th class="px-4 py-3 w-52">Progres</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-brown-800/75">
                    @foreach($targets as $idx => $target)
                        @php
                            $hasBaseline = $target->hasBaseline();
                            $effectiveTarget = $target->effectiveTarget();
                            $pct = $target->progressPercent();
                        @endphp
                        <tr class="hover:bg-charcoal-brown-800/40">
                            <td class="px-4 py-3.5 align-top">
                                <input type="hidden" name="targets[{{ $idx }}][id]" value="{{ $target->id }}">
                                <p class="font-semibold text-pearl-beige-50">{{ $target->metric_label }}</p>
                                <p class="text-[11px] text-grey-olive-400">Satuan: {{ $target->unit }} • PIC: {{ $target->pic_name }}</p>
                                @if($target->metric_key === 'monthly_revenue')
                                    <div class="mt-1.5 flex items-center gap-1.5 text-[10px] text-spicy-paprika-300">
                                        <span>Referensi kenaikan:</span>
                                        <input type="number" step="0.5" name="targets[{{ $idx }}][growth_percentage_ref]" value="{{ $target->growth_percentage_ref ?? 30 }}" class="w-16 rounded border border-charcoal-brown-800 bg-charcoal-brown-950 px-1.5 py-0.5 font-mono text-pearl-beige-50">
                                        <span>%</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <input type="number" step="any" name="targets[{{ $idx }}][baseline_value]" value="{{ $target->baseline_value !== null ? (float) $target->baseline_value : '' }}" placeholder="Isi baseline..." class="w-36 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 font-mono text-xs text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400">
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                @if($target->metric_key === 'monthly_revenue')
                                    <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950/60 px-3 py-2 font-mono text-xs text-spicy-paprika-300 w-36">
                                        {{ $effectiveTarget !== null ? 'Rp' . number_format($effectiveTarget, 0, ',', '.') : 'Otomatis (+30%)' }}
                                    </div>
                                    <input type="hidden" name="targets[{{ $idx }}][target_value]" value="{{ $effectiveTarget }}">
                                @else
                                    <input type="number" step="any" name="targets[{{ $idx }}][target_value]" value="{{ $target->target_value !== null ? (float) $target->target_value : '' }}" class="w-36 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 font-mono text-xs text-pearl-beige-50 focus:border-spicy-paprika-400">
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <input type="number" step="any" name="targets[{{ $idx }}][current_value]" value="{{ $target->current_value !== null ? (float) $target->current_value : '' }}" placeholder="Capaian aktual..." class="w-36 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 font-mono text-xs text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400">
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                @if(! $hasBaseline)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-pearl-beige-400/35 bg-pearl-beige-500/15 px-2.5 py-1 text-[11px] font-semibold text-pearl-beige-200">
                                        <i data-lucide="clock" class="h-3 w-3"></i>
                                        Menunggu Data Baseline
                                    </span>
                                @elseif($pct === null)
                                    <span class="inline-flex items-center gap-1 rounded-full border border-grey-olive-500/30 bg-grey-olive-500/10 px-2.5 py-1 text-[11px] text-grey-olive-300">
                                        Belum Ada Capaian Aktual
                                    </span>
                                @else
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="text-grey-olive-300">Tercapai</span>
                                        <span class="font-mono font-bold text-emerald-400">{{ $pct }}%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-charcoal-brown-800 overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ $pct }}%"></div>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <input type="text" name="targets[{{ $idx }}][notes]" value="{{ $target->notes }}" placeholder="Catatan..." class="w-full min-w-[160px] rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-charcoal-brown-200 placeholder-grey-olive-500">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-charcoal-brown-800 bg-grey-olive-900 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-grey-olive-400">Menyimpan data akan menandai nilai sebagai data aktual Anda dan menghitung ulang progres secara otomatis.</p>
            <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
                Simpan Semua Target & Baseline
            </button>
        </div>
    </form>
@endsection
