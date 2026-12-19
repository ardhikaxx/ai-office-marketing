@extends('layouts.app')

@section('title', 'Expense Management')

@section('content')
    <x-page-header
        title="Pencatatan Pengeluaran"
        subtitle="Catat biaya iklan, produksi konten, dan operasional pemasaran beserta bukti nota."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-finance')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Pengeluaran -->
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-4">Catat Pengeluaran Baru</h2>
            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Tanggal Pengeluaran</label>
                    <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Pos Anggaran</label>
                    <select name="budget_id" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="">Pilih kategori anggaran...</option>
                        @foreach($budgets as $b)
                            <option value="{{ $b->id }}">{{ $b->category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Divisi</label>
                    <select name="division_id" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="">Otomatis dari pos anggaran</option>
                        @foreach($divisions as $d)
                            <option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Keterangan Pengeluaran</label>
                    <input type="text" name="description" required placeholder="Contoh: Top-up Meta Ads Minggu 7" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-300 mb-1">Nominal (Rp)</label>
                        <input type="number" min="1" name="amount" required placeholder="150000" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white font-mono">
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Metode Bayar</label>
                        <input type="text" name="payment_method" value="Transfer / QRIS" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Bukti Nota / Struk (Opsional)</label>
                    <input type="file" name="receipt" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-slate-300">
                </div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">
                    Simpan Pengeluaran
                </button>
            </form>
        </div>

        <!-- Expense List -->
        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Riwayat Pengeluaran</h3>
                <span class="font-mono text-xs text-amber-300">Total: Rp{{ number_format($totalExpenses, 0, ',', '.') }} / Rp{{ number_format($totalBudget3Mo, 0, ',', '.') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[#243253] bg-[#0D1426] text-[11px] text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kategori & Keterangan</th>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1E2B48]">
                        @forelse($expenses as $exp)
                            <tr class="hover:bg-[#18233D]/40">
                                <td class="px-4 py-3 font-mono text-slate-300 whitespace-nowrap">{{ $exp->expense_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-white">{{ $exp->description }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $exp->category }} • {{ $exp->payment_method }}</p>
                                    @if($exp->receipt_path)
                                        <a href="{{ asset('storage/' . $exp->receipt_path) }}" target="_blank" class="text-[11px] text-blue-400 hover:underline">Lihat bukti nota</a>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-300">{{ $exp->division?->short_name ?? 'Umum' }}</td>
                                <td class="px-4 py-3 font-mono font-semibold text-amber-300 whitespace-nowrap">Rp{{ number_format((float) $exp->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('expenses.destroy', $exp) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Pengeluaran?', 'Data pengeluaran ini akan dihapus dari realisasi anggaran.', 'Ya, Hapus')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6"><x-empty-state icon="receipt" title="Belum ada pengeluaran" description="Catat pengeluaran pertama Anda menggunakan formulir di sebelah kiri." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($expenses->hasPages())
                <div class="border-t border-[#243253] px-4 py-3">{{ $expenses->links() }}</div>
            @endif
        </div>
    </div>
@endsection
