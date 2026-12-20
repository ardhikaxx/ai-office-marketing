@extends('layouts.app')

@section('title', 'Order Management')

@section('content')
    <x-page-header
        title="Pesanan Online & Medsos"
        subtitle="Catat pesanan dari WhatsApp, Instagram, TikTok, GoFood, GrabFood, dan ShopeeFood."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-data')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total Pesanan Tercatat" :value="$summary['count']" subtext="Seluruh kanal media sosial & pesan antar" icon="shopping-bag" accent="blue" />
        <x-stat-card label="Omzet Pesanan Tercatat" :value="'Rp' . number_format($summary['revenue'], 0, ',', '.')" subtext="Tidak termasuk pesanan dibatalkan" icon="banknote" accent="emerald" />
        <x-stat-card label="Kanal Aktif" :value="$summary['by_source']->count() . ' Kanal'" subtext="WA, IG, GoFood, GrabFood, ShopeeFood" icon="share-2" accent="amber" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Catat Pesanan Baru</h2>
            <form method="POST" action="{{ route('orders.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-grey-olive-300 mb-1">Hubungkan Pelanggan (Opsional)</label>
                    <select name="customer_record_id" onchange="if(this.selectedOptions[0].dataset.name) document.getElementById('ord_cust_name').value=this.selectedOptions[0].dataset.name" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                        <option value="">Pelanggan Baru / Umum</option>
                        @foreach($customers as $cust)<option value="{{ $cust->id }}" data-name="{{ $cust->name }}">{{ $cust->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Nama Pelanggan</label><input type="text" id="ord_cust_name" name="customer_name" required placeholder="Nama pemesan" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div><label class="block text-grey-olive-300 mb-1">Daftar Menu Dipesan</label><textarea name="menu_items" rows="2" required placeholder="Contoh: 2x Nasi Ayam Geprek + 2x Es Teh Manis" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Jumlah Porsi</label><input type="number" min="1" name="quantity" value="1" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Total Nominal (Rp)</label><input type="number" min="0" name="total_amount" required placeholder="38000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 font-mono"></div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div><label class="block text-grey-olive-300 mb-1">Tanggal</label><input type="date" name="order_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Sumber</label><select name="source" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-2 text-pearl-beige-50">@foreach(['WhatsApp', 'Instagram', 'TikTok', 'GoFood', 'GrabFood', 'ShopeeFood', 'Website', 'Walk-in'] as $src)<option>{{ $src }}</option>@endforeach</select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Status</label><select name="status" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-2 text-pearl-beige-50"><option value="baru">Baru</option><option value="diproses">Diproses</option><option value="selesai" selected>Selesai</option><option value="dibatalkan">Dibatalkan</option></select></div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Pesanan</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-pearl-beige-50">Riwayat Pesanan</h3>
                <form method="GET" action="{{ route('orders.index') }}" class="flex gap-2 text-xs">
                    <select name="source" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-900 px-2.5 py-1 text-pearl-beige-50">
                        <option value="">Semua Sumber</option>
                        @foreach(['WhatsApp', 'Instagram', 'TikTok', 'GoFood', 'GrabFood', 'ShopeeFood', 'Website', 'Walk-in'] as $src)<option @selected(request('source') === $src)>{{ $src }}</option>@endforeach
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-charcoal-brown-800 bg-charcoal-brown-950 text-[11px] text-grey-olive-400">
                        <tr><th class="px-4 py-3">Kode & Tgl</th><th class="px-4 py-3">Pelanggan & Menu</th><th class="px-4 py-3">Sumber</th><th class="px-4 py-3">Nominal</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Hapus</th></tr>
                    </thead>
                    <tbody class="divide-y divide-charcoal-brown-800/75">
                        @forelse($orders as $ord)
                            <tr class="hover:bg-charcoal-brown-800/40">
                                <td class="px-4 py-3 font-mono whitespace-nowrap"><span class="text-spicy-paprika-400">{{ $ord->order_code }}</span><span class="block text-[10px] text-grey-olive-400">{{ $ord->order_date->format('d M Y') }}</span></td>
                                <td class="px-4 py-3"><p class="font-semibold text-pearl-beige-50">{{ $ord->customer_name }}</p><p class="text-[11px] text-grey-olive-400">{{ $ord->menu_items }} ({{ $ord->quantity }} item)</p></td>
                                <td class="px-4 py-3"><span class="rounded bg-charcoal-brown-800 px-2 py-0.5 text-[11px] text-pearl-beige-200">{{ $ord->source }}</span></td>
                                <td class="px-4 py-3 font-mono font-semibold text-emerald-300 whitespace-nowrap">Rp{{ number_format((float) $ord->total_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('orders.update', $ord) }}">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-1 text-[11px] text-pearl-beige-50">
                                            @foreach(['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v)
                                                <option value="{{ $k }}" @selected($ord->status === $k)>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('orders.destroy', $ord) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Pesanan?', 'Pesanan akan dihapus.', 'Ya, Hapus')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6"><x-empty-state icon="shopping-bag" title="Belum ada pesanan" description="Catat pesanan dari WhatsApp atau aplikasi pesan antar di sebelah kiri." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())<div class="border-t border-charcoal-brown-800 px-4 py-3">{{ $orders->links() }}</div>@endif
        </div>
    </div>
@endsection
