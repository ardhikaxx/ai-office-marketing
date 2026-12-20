@extends('layouts.app')

@section('title', 'Promotion & Loyalty Management')

@section('content')
    <x-page-header
        title="Promosi & Program Loyalitas"
        subtitle="Rancang promo jam sepi, Paket Mahasiswa, Flash Sale 20 porsi, dan program Beli 10 Gratis 1."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- AI Promotion Generator -->
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-1 flex items-center gap-2">
                <i data-lucide="sparkles" class="h-4 w-4 text-pearl-beige-300"></i>
                Promotion Generator (Partnership Officer)
            </h2>
            <p class="text-[11px] text-grey-olive-400 mb-3">Masukkan menu, harga, dan margin keuntungan agar AI merancang promo yang aman profit.</p>
            <form method="POST" action="{{ route('promotions.generate') }}" class="grid grid-cols-2 gap-3 text-xs">
                @csrf
                <div class="col-span-2"><label class="block text-grey-olive-300 mb-1">Menu Target</label><input type="text" name="menu_name" list="promo-menus" required placeholder="Contoh: Nasi Ayam Geprek Sambal Bawang" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"><datalist id="promo-menus">@foreach($menus as $m)<option value="{{ $m->name }}">@endforeach</datalist></div>
                <div><label class="block text-grey-olive-300 mb-1">Harga Normal (Rp)</label><input type="number" name="price" required value="15000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Margin Keuntungan (%)</label><input type="number" name="margin" required value="40" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Target Pelanggan</label><input type="text" name="target_customer" required value="Mahasiswa & pekerja jam sepi" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Periode Promo</label><input type="text" name="period" required value="Senin–Jumat 14.00–16.00" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <button type="submit" class="col-span-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 py-2.5 font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer transition">Generate Konsep Promosi AI</button>
            </form>
            @if(session('generated_promo'))
                <div class="mt-4 max-h-56 overflow-y-auto rounded-xl border border-dark-khaki-600/50 bg-charcoal-brown-950 p-3.5 text-xs text-charcoal-brown-200 whitespace-pre-line">{{ session('generated_promo') }}</div>
            @endif
        </div>

        <!-- Form Tambah Promosi Baru -->
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-3">Simpan Program Promosi Baru</h2>
            <form method="POST" action="{{ route('promotions.store') }}" class="grid grid-cols-2 gap-3 text-xs">
                @csrf
                <div class="col-span-2"><label class="block text-grey-olive-300 mb-1">Nama Promosi</label><input type="text" name="title" required placeholder="Contoh: Happy Hour Diskon 15% (14.00–16.00)" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Jenis Promo</label>
                    <select name="promo_type" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                        @foreach(['Happy Hour', 'Paket Mahasiswa', 'UGC Story', 'Paket Keluarga', 'Flash Sale', 'Bundling', 'Loyalty', 'Platform Online', 'Lainnya'] as $pt)<option>{{ $pt }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Menu Target</label><input type="text" name="menu_target" placeholder="Semua Menu Utama" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div><label class="block text-grey-olive-300 mb-1">Harga Normal (Rp)</label><input type="number" name="normal_price" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Harga Promo (Rp)</label><input type="number" name="promo_price" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Kanal (Dine-in/WA/GoFood)</label><input type="text" name="channel" value="Dine-in & WhatsApp" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Kuota Porsi (Opsional)</label><input type="number" name="quota" placeholder="20" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div class="col-span-2"><label class="block text-grey-olive-300 mb-1">Syarat & Mekanisme</label><textarea name="mechanism" rows="2" placeholder="Contoh: Tunjukkan KTM atau upload story tag akun warung..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea></div>
                <label class="col-span-2 flex items-center gap-2 text-grey-olive-300">
                    <input type="checkbox" name="submit_approval" value="1" checked class="rounded border-charcoal-brown-700 bg-charcoal-brown-950 text-spicy-paprika-600">
                    Ajukan langsung ke Approval Center untuk disetujui pemilik
                </label>
                <button type="submit" class="col-span-2 rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Program Promosi</button>
            </form>
        </div>
    </div>

    <!-- Promotions List -->
    <div class="mb-6 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5"><h3 class="text-sm font-bold text-pearl-beige-50">Daftar Program Promosi ({{ $promotions->count() }})</h3></div>
        <div class="divide-y divide-charcoal-brown-800/75">
            @forelse($promotions as $promo)
                <div class="p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3 hover:bg-charcoal-brown-800/40 text-xs">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-pearl-beige-500/15 px-2 py-0.5 text-[10px] font-semibold text-pearl-beige-200">{{ $promo->promo_type }}</span>
                            <x-status-badge :status="$promo->status" />
                            <span class="text-grey-olive-400">{{ $promo->channel }}</span>
                        </div>
                        <h4 class="mt-1 text-sm font-bold text-pearl-beige-50">{{ $promo->title }}</h4>
                        <p class="text-grey-olive-400 mt-0.5">{{ $promo->mechanism }}</p>
                        @if($promo->normal_price !== null && $promo->promo_price !== null)
                            <p class="mt-1 font-mono text-[11px] text-emerald-300">Rp{{ number_format((float) $promo->normal_price, 0, ',', '.') }} → Rp{{ number_format((float) $promo->promo_price, 0, ',', '.') }} @if($promo->quota) • Kuota {{ $promo->quota }} porsi @endif • Terklaim: {{ $promo->actual_redemptions }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('promotions.update', $promo) }}" class="flex items-center gap-1.5">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1 text-[11px] text-pearl-beige-50">
                                <option value="draft" @selected($promo->status === 'draft')>Draft</option>
                                <option value="pending_approval" @selected($promo->status === 'pending_approval')>Menunggu Approval</option>
                                <option value="active" @selected($promo->status === 'active')>Aktif</option>
                                <option value="ended" @selected($promo->status === 'ended')>Berakhir</option>
                            </select>
                        </form>
                        <form method="POST" action="{{ route('promotions.destroy', $promo) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Promo?', 'Program promosi ini akan dihapus.', 'Ya, Hapus')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6"><x-empty-state icon="tag" title="Belum ada promosi" description="Tambahkan promo Happy Hour atau Paket Mahasiswa di atas." /></div>
            @endforelse
        </div>
    </div>

    <!-- Loyalty Program: Beli 10 Kali Gratis 1 -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-pearl-beige-50">Program Loyalitas: Beli 10 Kali Gratis 1 Porsi</h3>
                <p class="text-xs text-grey-olive-400">Catat stempel kunjungan pelanggan setia secara praktis dan klaim hadiah saat mencapai 10 stempel.</p>
            </div>
            <a href="{{ route('customers.index') }}" class="text-xs text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline">Kelola Database Pelanggan →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($loyaltyCustomers as $cust)
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-pearl-beige-50">{{ $cust->name }}</span>
                        <span class="font-mono font-bold {{ $cust->isEligibleForFreeMeal() ? 'text-emerald-400' : 'text-spicy-paprika-300' }}">{{ $cust->loyalty_stamps }}/10 Stempel</span>
                    </div>
                    <div class="mt-2 h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                        <div class="h-full rounded-full {{ $cust->isEligibleForFreeMeal() ? 'bg-emerald-500' : 'bg-spicy-paprika-500' }}" style="width: {{ min(100, $cust->loyalty_stamps * 10) }}%"></div>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <form method="POST" action="{{ route('customers.stamp', $cust) }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-spicy-paprika-500/15 border border-spicy-paprika-500/40 px-2.5 py-1 text-[11px] font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">+1 Stempel</button>
                        </form>
                        @if($cust->isEligibleForFreeMeal())
                            <form method="POST" action="{{ route('customers.stamp', $cust) }}">
                                @csrf
                                <input type="hidden" name="redeem" value="1">
                                <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-500 cursor-pointer transition">Klaim Gratis 1!</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
