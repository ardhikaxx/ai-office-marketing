@extends('layouts.app')

@section('title', 'Partnership Management')

@section('content')
    <x-page-header
        title="Kemitraan"
        subtitle="Kelola calon mitra, penawaran AI, dan estimasi ROI."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total Mitra" :value="$partners->count()" subtext="Mitra tercatat" icon="handshake" accent="cyan" />
        <x-stat-card label="Biaya Kolaborasi" :value="'Rp' . number_format($totalCollabCost, 0, ',', '.')" subtext="Barter & kolaborasi" icon="wallet" accent="amber" />
        <x-stat-card label="Estimasi Omzet" :value="'Rp' . number_format($totalEstRevenue, 0, ',', '.')" :subtext="$totalCollabCost > 0 ? 'Est. ROI ' . round((($totalEstRevenue - $totalCollabCost) / $totalCollabCost) * 100, 1) . '%' : 'Belum ada biaya'" icon="trending-up" accent="emerald" />
    </div>

    @if(session('partner_outreach'))
        <div class="mb-6 rounded-2xl border border-dark-khaki-600/50 bg-dark-khaki-900 p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-pearl-beige-200">Pesan Penawaran Kerja Sama dari Partnership Officer</h3>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('partner-outreach-box').innerText)" class="text-xs font-semibold text-spicy-paprika-400 hover:underline cursor-pointer">Salin Pesan</button>
            </div>
            <div id="partner-outreach-box" class="whitespace-pre-line text-xs text-charcoal-brown-200 leading-relaxed">{{ session('partner_outreach') }}</div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Tambah Calon Mitra Baru</h2>
            <form method="POST" action="{{ route('partnerships.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-grey-olive-300 mb-1">Nama Mitra / Akun</label><input type="text" name="name" required placeholder="Contoh: Raka Kuliner Depok" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Kategori</label><select name="category" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(['Food Blogger', 'Micro-Influencer', 'Komunitas Kuliner', 'Kampus', 'Kantor', 'Lainnya'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Status</label><select name="status" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(['prospek', 'dihubungi', 'negosiasi', 'aktif', 'selesai', 'ditolak'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach</select></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Kontak (WA/Email)</label><input type="text" name="contact_info" placeholder="0812xxx" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Akun IG/TikTok</label><input type="text" name="social_handle" placeholder="@akun" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-grey-olive-300 mb-1">Biaya Kolaborasi (Rp)</label><input type="number" name="collaboration_cost" value="0" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Estimasi Omzet (Rp)</label><input type="number" name="estimated_revenue" placeholder="500000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Detail Penawaran</label><textarea name="offer_details" rows="2" placeholder="Barter makan gratis + voucher untuk followers..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea></div>
                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Calon Mitra</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @forelse($partners as $partner)
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-grey-olive-400">
                                <span class="font-medium text-pearl-beige-200">{{ $partner->category }}</span>
                                @if($partner->social_handle)
                                    <span class="font-mono">• {{ $partner->social_handle }}</span>
                                @endif
                                @if($partner->followers_count)
                                    <span>• {{ number_format($partner->followers_count) }} followers</span>
                                @endif
                            </div>
                            <h3 class="mt-1 text-sm font-bold text-pearl-beige-50">{{ $partner->name }}</h3>
                            <p class="text-grey-olive-400">Kontak: {{ $partner->contact_info ?: '-' }}</p>
                            @if($partner->offer_details)<p class="mt-2 text-grey-olive-300">{{ $partner->offer_details }}</p>@endif
                            @if($partner->result_notes)<p class="mt-1 text-emerald-300">Hasil: {{ $partner->result_notes }}</p>@endif
                            <p class="mt-2 font-mono text-[11px] text-grey-olive-300">
                                Biaya: <strong class="text-pearl-beige-300">Rp{{ number_format((float) $partner->collaboration_cost, 0, ',', '.') }}</strong>
                                @if($partner->estimated_revenue) • Est. Omzet: <strong class="text-emerald-300">Rp{{ number_format((float) $partner->estimated_revenue, 0, ',', '.') }}</strong> @endif
                                @if($partner->estimatedRoiPercent() !== null) • Est. ROI: <strong class="text-spicy-paprika-300">{{ $partner->estimatedRoiPercent() }}%</strong> @endif
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('partnerships.outreach', $partner) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-dark-khaki-500/15 border border-dark-khaki-500/40 px-3 py-1.5 text-[11px] font-semibold text-pearl-beige-200 hover:bg-dark-khaki-700 hover:text-white cursor-pointer transition">
                                    <i data-lucide="sparkles" class="h-3 w-3"></i> Buat Pesan AI
                                </button>
                            </form>
                            <form method="POST" action="{{ route('partnerships.update', $partner) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-[11px] text-pearl-beige-50">
                                    @foreach(['prospek', 'dihubungi', 'negosiasi', 'aktif', 'selesai', 'ditolak'] as $st)
                                        <option value="{{ $st }}" @selected($partner->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('partnerships.destroy', $partner) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Mitra?', 'Data mitra ini akan dihapus.', 'Ya, Hapus')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state icon="handshake" title="Belum ada calon mitra" description="Mulai catat food blogger lokal, komunitas kuliner, kampus, atau kantor sekitar warung." />
            @endforelse
        </div>
    </div>
@endsection
