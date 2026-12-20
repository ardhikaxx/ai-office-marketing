@extends('layouts.app')

@section('title', 'Budget Management')

@section('content')
    <x-page-header
        title="Budget Management — Anggaran Digital Marketing"
        subtitle="Rencana anggaran bulanan & 3 bulan, realisasi pengeluaran, sisa dana, dan rekomendasi alokasi AI (setiap perubahan wajib disetujui pemilik)."
        :simulation="$budgets->contains('is_simulation', true)"
    >
        <form method="POST" action="{{ route('budgets.ai-recommend') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer transition">
                <i data-lucide="sparkles" class="h-4 w-4 text-pearl-beige-300"></i>
                Rekomendasi Alokasi AI
            </button>
        </form>
    </x-page-header>

    @include('partials.tabs-finance')

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Rencana Anggaran / Bulan" :value="'Rp' . number_format($totalMonthly, 0, ',', '.')" subtext="Acuan awal: Rp2.035.000/bln (dapat diubah)" icon="wallet" accent="blue" />
        <x-stat-card label="Total Anggaran 3 Bulan" :value="'Rp' . number_format($totalThreeMonth, 0, ',', '.')" subtext="Acuan awal: Rp6.105.000 / 3 bln" icon="calendar-range" accent="violet" />
        <x-stat-card label="Realisasi Tercatat" :value="'Rp' . number_format($totalRealized, 0, ',', '.')" :subtext="'Terpakai: ' . $usedPercent . '%'" icon="receipt" accent="amber" />
        <x-stat-card label="Sisa Anggaran 3 Bulan" :value="'Rp' . number_format($remainingThreeMonth, 0, ',', '.')" subtext="Dihitung otomatis dari pengeluaran" icon="piggy-bank" :accent="$remainingThreeMonth >= 0 ? 'emerald' : 'rose'" />
    </div>

    @if(session('ai_budget_recommendation'))
        <div class="mb-6 rounded-2xl border border-dark-khaki-600/50 bg-dark-khaki-900 p-5">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-pearl-beige-200">Rekomendasi Alokasi Budget dari Ads Specialist (Diajukan ke Approval Center)</h2>
                <a href="{{ route('approvals.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Buka Approval Center →</a>
            </div>
            <div class="whitespace-pre-line text-xs text-charcoal-brown-200 leading-relaxed">{{ session('ai_budget_recommendation') }}</div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Budget Categories Table -->
        <div class="lg:col-span-2 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-pearl-beige-50">Rincian Kategori Anggaran</h3>
                <button type="button" onclick="document.getElementById('modal-add-budget').classList.remove('hidden')" class="rounded-lg bg-spicy-paprika-500/15 border border-spicy-paprika-500/40 px-3 py-1 text-xs font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">
                    + Kategori
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-charcoal-brown-800 bg-charcoal-brown-950 text-[11px] text-grey-olive-400">
                        <tr>
                            <th class="px-4 py-3">Kategori & Divisi</th>
                            <th class="px-4 py-3">Anggaran / Bulan</th>
                            <th class="px-4 py-3">Anggaran 3 Bln</th>
                            <th class="px-4 py-3">Realisasi</th>
                            <th class="px-4 py-3">Sisa 3 Bln</th>
                            <th class="px-4 py-3 text-right">Ubah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-charcoal-brown-800/75">
                        @foreach($budgets as $b)
                            @php
                                $realized = (float) ($b->realized_amount ?? 0);
                                $rem = (float) $b->three_month_amount - $realized;
                            @endphp
                            <tr class="hover:bg-charcoal-brown-800/40">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-pearl-beige-50">
                                        {{ $b->category }}
                                        @if($b->is_simulation)
                                            <span class="ml-1 rounded bg-pearl-beige-500/15 px-1.5 py-0.5 text-[10px] font-medium text-pearl-beige-200">Simulasi</span>
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-grey-olive-400">{{ $b->division?->short_name ?? 'Umum' }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-charcoal-brown-200">Rp{{ number_format((float) $b->monthly_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono text-pearl-beige-50 font-semibold">Rp{{ number_format((float) $b->three_month_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono text-pearl-beige-300">Rp{{ number_format($realized, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono {{ $rem >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">Rp{{ number_format($rem, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick='openEditBudget(@json($b))' class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-[11px] text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">Edit</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Spending per Division -->
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h3 class="text-sm font-bold text-pearl-beige-50 mb-4">Laporan Anggaran per Divisi</h3>
            <div class="space-y-4">
                @foreach($expensesByDivision as $div)
                    @php
                        $plan = (float) ($div->planned_three_month ?? 0);
                        $real = (float) ($div->realized_total ?? 0);
                        $pct = $plan > 0 ? min(100, round(($real / $plan) * 100, 1)) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-pearl-beige-50 flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                {{ $div->short_name }}
                            </span>
                            <span class="font-mono text-[11px] text-grey-olive-300">Rp{{ number_format($real, 0, ',', '.') }} / Rp{{ number_format($plan, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $pct }}%; background-color: {{ $div->color_hex }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Add Budget -->
    <div id="modal-add-budget" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <h2 class="text-base font-bold text-pearl-beige-50 mb-4">Tambah Kategori Anggaran</h2>
            <form method="POST" action="{{ route('budgets.store') }}" class="space-y-3">
                @csrf
                <div><label class="block text-grey-olive-300 mb-1">Nama Kategori</label><input type="text" name="category" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Divisi Penanggung Jawab</label>
                    <select name="division_id" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                        <option value="">Umum</option>
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Anggaran Bulanan (Rp)</label><input type="number" min="0" name="monthly_amount" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Catatan</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-budget').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Budget -->
    <div id="modal-edit-budget" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <h2 class="text-base font-bold text-pearl-beige-50 mb-4">Ubah Rencana Anggaran</h2>
            <form id="edit-budget-form" method="POST" action="" class="space-y-3">
                @csrf
                @method('PUT')
                <div><label class="block text-grey-olive-300 mb-1">Nama Kategori</label><input type="text" name="category" id="eb_category" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Divisi</label>
                    <select name="division_id" id="eb_division_id" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                        <option value="">Umum</option>
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Anggaran Bulanan (Rp)</label><input type="number" min="0" name="monthly_amount" id="eb_monthly" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Catatan</label><textarea name="notes" id="eb_notes" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit-budget').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditBudget(b) {
        document.getElementById('edit-budget-form').action = `/budgets/${b.id}`;
        document.getElementById('eb_category').value = b.category;
        document.getElementById('eb_division_id').value = b.division_id ?? '';
        document.getElementById('eb_monthly').value = Number(b.monthly_amount);
        document.getElementById('eb_notes').value = b.notes ?? '';
        document.getElementById('modal-edit-budget').classList.remove('hidden');
    }
</script>
@endpush
