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
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-xs font-semibold text-white hover:bg-violet-500 cursor-pointer">
                <i data-lucide="sparkles" class="h-4 w-4"></i>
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
        <div class="mb-6 rounded-2xl border border-violet-500/40 bg-[#11182C] p-5">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-violet-300">Rekomendasi Alokasi Budget dari Ads Specialist (Diajukan ke Approval Center)</h2>
                <a href="{{ route('approvals.index') }}" class="text-xs font-semibold text-amber-300 hover:underline">Buka Approval Center →</a>
            </div>
            <div class="whitespace-pre-line text-xs text-slate-200 leading-relaxed">{{ session('ai_budget_recommendation') }}</div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Budget Categories Table -->
        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Rincian Kategori Anggaran</h3>
                <button type="button" onclick="document.getElementById('modal-add-budget').classList.remove('hidden')" class="rounded-lg bg-blue-600/20 border border-blue-500/40 px-3 py-1 text-xs font-semibold text-blue-300 hover:bg-blue-600 hover:text-white cursor-pointer">
                    + Kategori
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[#243253] bg-[#0D1426] text-[11px] text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Kategori & Divisi</th>
                            <th class="px-4 py-3">Anggaran / Bulan</th>
                            <th class="px-4 py-3">Anggaran 3 Bln</th>
                            <th class="px-4 py-3">Realisasi</th>
                            <th class="px-4 py-3">Sisa 3 Bln</th>
                            <th class="px-4 py-3 text-right">Ubah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1E2B48]">
                        @foreach($budgets as $b)
                            @php
                                $realized = (float) ($b->realized_amount ?? 0);
                                $rem = (float) $b->three_month_amount - $realized;
                            @endphp
                            <tr class="hover:bg-[#18233D]/40">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-white">
                                        {{ $b->category }}
                                        @if($b->is_simulation)
                                            <span class="ml-1 rounded bg-amber-500/15 px-1.5 py-0.5 text-[10px] font-medium text-amber-300">Simulasi</span>
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-slate-400">{{ $b->division?->short_name ?? 'Umum' }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-slate-200">Rp{{ number_format((float) $b->monthly_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono text-white font-semibold">Rp{{ number_format((float) $b->three_month_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono text-amber-300">Rp{{ number_format($realized, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono {{ $rem >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">Rp{{ number_format($rem, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick='openEditBudget(@json($b))' class="rounded-lg border border-[#243253] bg-[#18233D] px-2.5 py-1 text-[11px] text-slate-200 hover:text-white cursor-pointer">Edit</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Spending per Division -->
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h3 class="text-sm font-bold text-white mb-4">Laporan Anggaran per Divisi</h3>
            <div class="space-y-4">
                @foreach($expensesByDivision as $div)
                    @php
                        $plan = (float) ($div->planned_three_month ?? 0);
                        $real = (float) ($div->realized_total ?? 0);
                        $pct = $plan > 0 ? min(100, round(($real / $plan) * 100, 1)) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-white flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                {{ $div->short_name }}
                            </span>
                            <span class="font-mono text-[11px] text-slate-300">Rp{{ number_format($real, 0, ',', '.') }} / Rp{{ number_format($plan, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-[#18233D] overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $pct }}%; background-color: {{ $div->color_hex }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Add Budget -->
    <div id="modal-add-budget" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-[#243253] bg-[#11182C] p-6 text-xs">
            <h2 class="text-base font-bold text-white mb-4">Tambah Kategori Anggaran</h2>
            <form method="POST" action="{{ route('budgets.store') }}" class="space-y-3">
                @csrf
                <div><label class="block text-slate-300 mb-1">Nama Kategori</label><input type="text" name="category" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div>
                    <label class="block text-slate-300 mb-1">Divisi Penanggung Jawab</label>
                    <select name="division_id" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="">Umum</option>
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-slate-300 mb-1">Anggaran Bulanan (Rp)</label><input type="number" min="0" name="monthly_amount" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Catatan</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-budget').classList.add('hidden')" class="rounded-xl border border-[#243253] px-4 py-2 text-slate-300 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Budget -->
    <div id="modal-edit-budget" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-[#243253] bg-[#11182C] p-6 text-xs">
            <h2 class="text-base font-bold text-white mb-4">Ubah Rencana Anggaran</h2>
            <form id="edit-budget-form" method="POST" action="" class="space-y-3">
                @csrf
                @method('PUT')
                <div><label class="block text-slate-300 mb-1">Nama Kategori</label><input type="text" name="category" id="eb_category" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div>
                    <label class="block text-slate-300 mb-1">Divisi</label>
                    <select name="division_id" id="eb_division_id" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="">Umum</option>
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-slate-300 mb-1">Anggaran Bulanan (Rp)</label><input type="number" min="0" name="monthly_amount" id="eb_monthly" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Catatan</label><textarea name="notes" id="eb_notes" rows="2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit-budget').classList.add('hidden')" class="rounded-xl border border-[#243253] px-4 py-2 text-slate-300 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white cursor-pointer">Simpan Perubahan</button>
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
