@extends('layouts.app')

@section('title', 'Partnership Management')

@section('content')
    <x-page-header
        title="Kemitraan & Kolaborasi"
        subtitle="Catat calon mitra food blogger, micro-influencer, kampus, dan kantor lengkap dengan pesan penawaran AI."
        :simulation="$project->is_demo"
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total Mitra Tercatat" :value="$partners->count()" subtext="Influencer, komunitas, kampus & kantor" icon="handshake" accent="cyan" />
        <x-stat-card label="Total Biaya Kolaborasi" :value="'Rp' . number_format($totalCollabCost, 0, ',', '.')" subtext="Barter & fee kolaborasi" icon="wallet" accent="amber" />
        <x-stat-card label="Estimasi Omzet Mitra" :value="'Rp' . number_format($totalEstRevenue, 0, ',', '.')" :subtext="$totalCollabCost > 0 ? 'Estimasi ROI: ' . round((($totalEstRevenue - $totalCollabCost) / $totalCollabCost) * 100, 1) . '%' : 'Tambahkan biaya untuk hitung ROI'" icon="trending-up" accent="emerald" />
    </div>

    @if(session('partner_outreach'))
        <div class="mb-6 rounded-2xl border border-cyan-500/40 bg-[#11182C] p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-cyan-300">Pesan Penawaran Kerja Sama dari Partnership Officer</h3>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('partner-outreach-box').innerText)" class="text-xs font-semibold text-blue-400 hover:underline cursor-pointer">Salin Pesan</button>
            </div>
            <div id="partner-outreach-box" class="whitespace-pre-line text-xs text-slate-200 leading-relaxed">{{ session('partner_outreach') }}</div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-4">Tambah Calon Mitra Baru</h2>
            <form method="POST" action="{{ route('partnerships.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-slate-300 mb-1">Nama Mitra / Akun</label><input type="text" name="name" required placeholder="Contoh: Raka Kuliner Depok" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-slate-300 mb-1">Kategori</label><select name="category" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(['Food Blogger', 'Micro-Influencer', 'Komunitas Kuliner', 'Kampus', 'Kantor', 'Lainnya'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
                    <div><label class="block text-slate-300 mb-1">Status</label><select name="status" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(['prospek', 'dihubungi', 'negosiasi', 'aktif', 'selesai', 'ditolak'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach</select></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-slate-300 mb-1">Kontak (WA/Email)</label><input type="text" name="contact_info" placeholder="0812xxx" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                    <div><label class="block text-slate-300 mb-1">Akun IG/TikTok</label><input type="text" name="social_handle" placeholder="@akun" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div><label class="block text-slate-300 mb-1">Biaya Kolaborasi (Rp)</label><input type="number" name="collaboration_cost" value="0" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                    <div><label class="block text-slate-300 mb-1">Estimasi Omzet (Rp)</label><input type="number" name="estimated_revenue" placeholder="500000" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                </div>
                <div><label class="block text-slate-300 mb-1">Detail Penawaran</label><textarea name="offer_details" rows="2" placeholder="Barter makan gratis + voucher untuk followers..." class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea></div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Simpan Calon Mitra</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @forelse($partners as $partner)
                <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold text-cyan-300">{{ $partner->category }}</span>
                                <span class="font-mono text-[11px] text-slate-400">{{ $partner->social_handle }} @if($partner->followers_count) • {{ number_format($partner->followers_count) }} followers @endif</span>
                            </div>
                            <h3 class="mt-1 text-sm font-bold text-white">{{ $partner->name }}</h3>
                            <p class="text-slate-400">Kontak: {{ $partner->contact_info ?: '-' }}</p>
                            @if($partner->offer_details)<p class="mt-2 text-slate-300">{{ $partner->offer_details }}</p>@endif
                            @if($partner->result_notes)<p class="mt-1 text-emerald-300">Hasil: {{ $partner->result_notes }}</p>@endif
                            <p class="mt-2 font-mono text-[11px] text-slate-300">
                                Biaya: <strong class="text-amber-300">Rp{{ number_format((float) $partner->collaboration_cost, 0, ',', '.') }}</strong>
                                @if($partner->estimated_revenue) • Est. Omzet: <strong class="text-emerald-300">Rp{{ number_format((float) $partner->estimated_revenue, 0, ',', '.') }}</strong> @endif
                                @if($partner->estimatedRoiPercent() !== null) • Est. ROI: <strong class="text-cyan-300">{{ $partner->estimatedRoiPercent() }}%</strong> @endif
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('partnerships.outreach', $partner) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-violet-600/20 border border-violet-500/40 px-3 py-1.5 text-[11px] font-semibold text-violet-200 hover:bg-violet-600 hover:text-white cursor-pointer">
                                    <i data-lucide="sparkles" class="h-3 w-3"></i> Buat Pesan AI
                                </button>
                            </form>
                            <form method="POST" action="{{ route('partnerships.update', $partner) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-[11px] text-white">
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
