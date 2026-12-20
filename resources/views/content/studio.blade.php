@extends('layouts.app')

@section('title', 'Content Studio')

@section('content')
    <x-page-header
        title="Content Studio — Buat Konten AI"
        subtitle="Cukup isi nama menu, harga, dan promo — Content Planner akan membuatkan caption dan ide konten siap pakai."
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <!-- AI Content Generator Form -->
        <div class="lg:col-span-7 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-1 flex items-center gap-2">
                <i data-lucide="sparkles" class="h-4 w-4 text-spicy-paprika-400"></i>
                Generator Konten Otomatis (Content Planner)
            </h2>
            <p class="text-[11px] text-grey-olive-400 mb-4">Cukup isi menu, harga, dan jenis promo. AI menyusun caption sesuai formula Hook, Cerita/Manfaat, Penawaran, CTA, dan Hashtag.</p>

            <form method="POST" action="{{ route('content.studio.generate') }}" class="space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Platform</label>
                        <select name="platform" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                            @foreach(\App\Models\Content::PLATFORMS as $pl)<option value="{{ $pl }}">{{ $pl }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Jenis Konten</label>
                        <select name="content_type" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                            @foreach(\App\Models\Content::TYPES as $tp)<option value="{{ $tp }}">{{ $tp }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Content Pillar</label>
                        <select name="pillar" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                            @foreach(\App\Models\Content::PILLARS as $pil => $pct)<option value="{{ $pil }}">{{ $pil }} ({{ $pct }}%)</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Gaya Bahasa</label>
                        <select name="tone" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                            @foreach(\App\Models\Content::TONES as $tk => $tl)<option value="{{ $tk }}">{{ $tl }}</option>@endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Nama Menu</label>
                        <input type="text" name="menu_name" list="studio-menus" required placeholder="Contoh: Nasi Ayam Geprek Sambal Bawang" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                        <datalist id="studio-menus">@foreach($menus as $m)<option value="{{ $m->name }}">@endforeach</datalist>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Harga</label>
                        <input type="text" name="price_info" placeholder="Contoh: Rp15.000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Jenis Promosi</label>
                        <input type="text" name="promo_info" placeholder="Contoh: Happy Hour diskon 15% jam 14.00–16.00" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Target Audiens</label>
                        <input type="text" name="target_audience" placeholder="Contoh: Mahasiswa & karyawan sekitar kampus" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Tujuan Konten</label>
                        <input type="text" name="goal" value="Meningkatkan pesan WhatsApp & kunjungan warung" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Deskripsi / Catatan Tambahan</label>
                        <input type="text" name="extra_notes" placeholder="Contoh: Tekankan sambal ulek dadakan & porsi kenyang" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
                    Generate Konten & Simpan sebagai Draft
                </button>
            </form>
        </div>

        <!-- Right: 5 Content Pillar Distribution + AI Idea Generator -->
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-2">AI Idea Generator (5 Content Pillar)</h3>
                <p class="text-[11px] text-grey-olive-400 mb-3">Hasilkan 10 ide konten segar lengkap dengan Hook 3 detik pertama.</p>
                <form method="POST" action="{{ route('content.studio.ideas') }}" class="flex gap-2 text-xs">
                    @csrf
                    <select name="pillar" class="flex-1 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                        <option value="Semua 5 Content Pillar">Semua 5 Content Pillar</option>
                        @foreach(\App\Models\Content::PILLARS as $pil => $pct)
                            <option value="{{ $pil }}">{{ $pil }} ({{ $pct }}%)</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer shrink-0 transition">Buat Ide</button>
                </form>

                @if(session('generated_ideas'))
                    <div class="mt-4 max-h-52 overflow-y-auto rounded-xl border border-dark-khaki-600/50 bg-charcoal-brown-950 p-3.5 text-xs text-charcoal-brown-200 whitespace-pre-line">{{ session('generated_ideas') }}</div>
                @endif
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-xs font-bold text-pearl-beige-50 mb-3">Sebaran Konten Tersimpan per Pilar</h3>
                <div class="space-y-2 text-xs">
                    @foreach(\App\Models\Content::PILLARS as $pil => $pct)
                        <div class="flex items-center justify-between">
                            <span class="text-grey-olive-300">{{ $pil }} <span class="text-grey-olive-500">({{ $pct }}%)</span></span>
                            <span class="font-mono font-bold text-pearl-beige-300">{{ $pillarCounts[$pil] ?? 0 }} item</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if(session('generated_content'))
        <div class="mb-6 rounded-2xl border border-emerald-500/40 bg-charcoal-brown-900 p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-emerald-300">Hasil Generate Terbaru (Sudah Tersimpan di Daftar Draft)</h3>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('gen-content-box').innerText)" class="text-xs font-semibold text-spicy-paprika-400 hover:underline cursor-pointer">Salin Teks</button>
            </div>
            <div id="gen-content-box" class="whitespace-pre-line text-xs text-charcoal-brown-200 leading-relaxed">{{ session('generated_content') }}</div>
        </div>
    @endif

    <!-- Saved Contents Library -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <h2 class="text-sm font-bold text-pearl-beige-50">Pustaka Konten Tersimpan</h2>
            <form method="GET" action="{{ route('content.studio') }}" class="flex flex-wrap gap-2 text-xs">
                <select name="platform" onchange="this.form.submit()" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50">
                    <option value="">Semua Platform</option>
                    @foreach(\App\Models\Content::PLATFORMS as $pl)<option value="{{ $pl }}" @selected(request('platform') === $pl)>{{ $pl }}</option>@endforeach
                </select>
                <select name="pillar" onchange="this.form.submit()" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50">
                    <option value="">Semua Pilar</option>
                    @foreach(array_keys(\App\Models\Content::PILLARS) as $pil)<option value="{{ $pil }}" @selected(request('pillar') === $pil)>{{ $pil }}</option>@endforeach
                </select>
                <select name="status" onchange="this.form.submit()" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Content::STATUSES as $sk => $sl)<option value="{{ $sk }}" @selected(request('status') === $sk)>{{ $sl }}</option>@endforeach
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($contents as $item)
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-4 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-semibold text-spicy-paprika-300">{{ $item->platform }} • {{ $item->content_type }} • {{ $item->pillar }}</span>
                            <x-status-badge :status="$item->status" />
                        </div>
                        <h3 class="text-sm font-bold text-pearl-beige-50">{{ $item->title }}</h3>
                        <p id="content-text-{{ $item->id }}" class="mt-2 text-xs text-grey-olive-300 whitespace-pre-line line-clamp-5">{{ $item->hook ? $item->hook . "\n\n" : '' }}{{ $item->body }}</p>
                        @if($item->hashtags)
                            <p class="mt-1.5 text-[11px] text-pearl-beige-300">{{ $item->hashtags }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-charcoal-brown-800/75 flex flex-wrap items-center gap-2 text-[11px]">
                        <button type="button" onclick="copyTextToClipboard(document.getElementById('content-text-{{ $item->id }}').innerText)" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">Salin</button>
                        <button type="button" onclick='openEditContent(@json($item))' class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-charcoal-brown-200 hover:border-spicy-paprika-500 cursor-pointer transition">Edit / Status</button>
                        <form method="POST" action="{{ route('content.studio.duplicate', $item) }}">@csrf<button type="submit" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">Duplikasi</button></form>
                        @if($item->status === 'draft')
                            <form method="POST" action="{{ route('content.studio.approval', $item) }}">@csrf<button type="submit" class="rounded-lg border border-pearl-beige-400/40 bg-pearl-beige-500/15 px-2.5 py-1 font-semibold text-pearl-beige-200 hover:bg-pearl-beige-500/25 cursor-pointer transition">Ajukan Approval</button></form>
                        @endif
                        <form method="POST" action="{{ route('content.studio.destroy', $item) }}" class="ml-auto" onsubmit="return confirmFormSubmit(this, 'Hapus Konten?', 'Konten ini akan dihapus permanen.', 'Ya, Hapus')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2"><x-empty-state icon="sparkles" title="Belum ada konten tersimpan" description="Gunakan Content Generator di atas untuk membuat konten pertama Anda." /></div>
            @endforelse
        </div>
        @if($contents->hasPages())
            <div class="mt-4">{{ $contents->links() }}</div>
        @endif
    </div>

    <!-- Modal Edit Content -->
    <div id="modal-edit-content" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-xl rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <h2 class="text-base font-bold text-pearl-beige-50 mb-4">Edit Konten & Ubah Status</h2>
            <form id="edit-content-form" method="POST" action="" class="space-y-3">
                @csrf @method('PUT')
                <div><label class="block text-grey-olive-300 mb-1">Judul</label><input type="text" name="title" id="ec_title" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div class="grid grid-cols-3 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Platform</label><select name="platform" id="ec_platform" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::PLATFORMS as $pl)<option value="{{ $pl }}">{{ $pl }}</option>@endforeach</select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Pillar</label><select name="pillar" id="ec_pillar" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(array_keys(\App\Models\Content::PILLARS) as $pil)<option value="{{ $pil }}">{{ $pil }}</option>@endforeach</select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Status</label><select name="status" id="ec_status" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::STATUSES as $sk => $sl)<option value="{{ $sk }}">{{ $sl }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Isi Konten / Caption</label><textarea name="body" id="ec_body" rows="7" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div><label class="block text-grey-olive-300 mb-1">Hashtag</label><input type="text" name="hashtags" id="ec_hashtags" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit-content').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Konten</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditContent(item) {
        document.getElementById('edit-content-form').action = `/content-studio/${item.id}`;
        document.getElementById('ec_title').value = item.title;
        document.getElementById('ec_platform').value = item.platform;
        document.getElementById('ec_pillar').value = item.pillar;
        document.getElementById('ec_status').value = item.status;
        document.getElementById('ec_body').value = item.body;
        document.getElementById('ec_hashtags').value = item.hashtags || '';
        document.getElementById('modal-edit-content').classList.remove('hidden');
    }
</script>
@endpush
