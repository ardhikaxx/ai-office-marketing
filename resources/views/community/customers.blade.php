@extends('layouts.app')

@section('title', 'Customer Management')

@section('content')
    <x-page-header
        title="Pelanggan, Ulasan & UGC"
        subtitle="Kelola pelanggan loyal, ulasan, konten UGC, serta sapa pelanggan yang belum memesan >30 hari."
        :simulation="$project->is_demo"
    >
        <a href="{{ route('divisions.show', 'community-customer-service') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500 transition">
            Reply Assistant & Draft WA
        </a>
    </x-page-header>

    @include('partials.tabs-data')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Pelanggan Loyal & VIP" :value="$loyalCount" subtext="Pelanggan repeat order aktif" icon="heart" accent="emerald" />
        <x-stat-card label="Inaktif > 30 Hari" :value="$inactiveOver30->count()" subtext="Perlu sapaan reaktivasi WA" icon="user-x" accent="rose" />
        <x-stat-card label="Konten UGC Tercatat" :value="$ugcCount" subtext="Story / testimoni pelanggan" icon="camera" accent="violet" />
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('customers.index') }}" class="rounded-xl border px-3.5 py-1.5 font-semibold transition {{ $filter === '' ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Semua</a>
        <a href="{{ route('customers.index', ['filter' => 'loyal']) }}" class="rounded-xl border px-3.5 py-1.5 font-semibold transition {{ $filter === 'loyal' ? 'border-emerald-500 bg-emerald-600/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Loyal & VIP</a>
        <a href="{{ route('customers.index', ['filter' => 'inactive']) }}" class="rounded-xl border px-3.5 py-1.5 font-semibold transition {{ $filter === 'inactive' ? 'border-rose-500 bg-rose-600/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Inaktif &gt; 30 Hari ({{ $inactiveOver30->count() }})</a>
        <a href="{{ route('customers.index', ['filter' => 'ugc']) }}" class="rounded-xl border px-3.5 py-1.5 font-semibold transition {{ $filter === 'ugc' ? 'border-dark-khaki-400 bg-dark-khaki-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Memiliki UGC</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Tambah Catatan Pelanggan</h2>
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-grey-olive-300 mb-1">Nama Pelanggan</label><input type="text" name="name" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">WhatsApp</label><input type="text" name="whatsapp" placeholder="62812xxx" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Instagram</label><input type="text" name="instagram_handle" placeholder="@nama" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Segmen</label><select name="segment" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50"><option value="reguler">Reguler</option><option value="loyal">Loyal</option><option value="vip">VIP</option><option value="inaktif">Inaktif</option></select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Order Terakhir</label><input type="date" name="last_order_date" value="{{ now()->toDateString() }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Rating Ulasan (1–5)</label><input type="number" min="1" max="5" name="review_rating" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Stempel Loyalitas</label><input type="number" min="0" name="loyalty_stamps" value="1" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Ulasan Pelanggan</label><textarea name="review_text" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div><label class="block text-grey-olive-300 mb-1">Link UGC / Story (Opsional)</label><input type="text" name="ugc_link" placeholder="https://instagram.com/..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Pelanggan</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @forelse($customers as $c)
                <div class="rounded-2xl border {{ $c->isInactiveOver30Days() ? 'border-rose-500/40' : 'border-charcoal-brown-800' }} bg-charcoal-brown-900 p-4 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-bold text-pearl-beige-50">{{ $c->name }}</h3>
                                <span class="rounded-full bg-charcoal-brown-800 px-2.5 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">{{ strtoupper($c->segment) }}</span>
                                @if($c->isInactiveOver30Days())
                                    <span class="rounded-full bg-rose-500/15 border border-rose-500/35 px-2.5 py-0.5 text-[10px] font-semibold text-rose-300">Inaktif &gt; 30 Hari</span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-grey-olive-400">WA: {{ $c->whatsapp ?: '-' }} • IG: {{ $c->instagram_handle ?: '-' }} • Order Terakhir: {{ $c->last_order_date?->format('d M Y') ?? '-' }}</p>
                            <p class="mt-1 font-mono text-[11px] text-grey-olive-300">{{ $c->total_orders }} pesanan • Total Rp{{ number_format((float) $c->total_spent, 0, ',', '.') }} • Stempel {{ $c->loyalty_stamps }}/10</p>
                            @if($c->review_text)
                                <p class="mt-2 rounded-xl border border-charcoal-brown-800/80 bg-charcoal-brown-950 p-2.5 text-grey-olive-300">★ {{ $c->review_rating ?? 5 }}/5 — "{{ $c->review_text }}"</p>
                            @endif
                            @if($c->ugc_link)
                                <a href="{{ $c->ugc_link }}" target="_blank" class="mt-1.5 inline-block text-pearl-beige-300 hover:underline">Lihat Konten UGC →</a>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('customers.stamp', $c) }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-2.5 py-1.5 text-[11px] font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">+1 Stempel</button>
                            </form>
                            <form method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Pelanggan?', 'Data pelanggan akan dihapus.', 'Ya, Hapus')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state icon="users" title="Belum ada data pelanggan" description="Catat pelanggan dari WhatsApp dan media sosial di formulir sebelah kiri." />
            @endforelse
        </div>
    </div>
@endsection
