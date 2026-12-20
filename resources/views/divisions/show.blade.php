@extends('layouts.app')

@section('title', $division->name)

@section('content')
    <x-page-header
        :title="$division->name"
        :subtitle="$division->room_label"
        :simulation="$project->is_demo"
    >
        <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.remove('hidden')" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3.5 py-2 text-xs font-semibold text-charcoal-brown-200 hover:border-spicy-paprika-500 transition cursor-pointer">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Tambah AI
        </button>
        @if($agent)
            <a href="{{ route('agents.chat', $agent->slug) }}" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
                <i data-lucide="message-square" class="h-4 w-4"></i>
                Chat {{ $agent->name }}
            </a>
        @endif
    </x-page-header>

    <!-- 7-Division Switcher Bar -->
    <div class="mb-6 flex flex-wrap items-center gap-1.5 rounded-2xl border border-charcoal-brown-800 bg-grey-olive-900 p-1.5 text-xs">
        <a href="{{ route('agents.index') }}" class="rounded-xl px-3 py-1.5 font-medium text-grey-olive-400 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">← Semua</a>
        @foreach($sidebarDivisions ?? [] as $sd)
            <a href="{{ route('divisions.show', $sd->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 font-semibold transition {{ $sd->id === $division->id ? 'bg-spicy-paprika-600 text-white' : 'text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50' }}">
                <span class="h-2 w-2 rounded-full" style="background-color: {{ $sd->color_hex }}"></span>
                {{ $sd->short_name }}
            </a>
        @endforeach
    </div>

    <!-- AI Agents inside This Division -->
    <div class="mb-6 grid grid-cols-1 {{ $agents->count() > 1 ? 'md:grid-cols-2' : '' }} gap-4">
        @foreach($agents as $divAgent)
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold text-white" style="background-color: {{ $divAgent->avatar_color ?: $division->color_hex }}">
                            {{ strtoupper(substr($divAgent->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-pearl-beige-50">{{ $divAgent->name }}</h2>
                                <x-status-badge :status="$divAgent->status" />
                            </div>
                            <p class="text-[11px] text-grey-olive-400">{{ $divAgent->role_title }}</p>
                        </div>
                    </div>
                    @if($agents->count() > 1)
                        <form method="POST" action="{{ route('agents.destroy', $divAgent) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Agent?', 'AI Agent {{ $divAgent->name }} akan dihapus.', 'Ya, Hapus')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[11px] text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                        </form>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-charcoal-brown-800/75">
                    <a href="{{ route('agents.chat', $divAgent->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-spicy-paprika-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
                        <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                        Chat
                    </a>
                    @foreach(array_slice($divAgent->quick_actions ?? [], 0, 3) as $qa)
                        <a href="{{ route('agents.chat', ['agentSlug' => $divAgent->slug, 'prompt' => $qa['prompt']]) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1.5 text-[11px] font-medium text-charcoal-brown-200 hover:border-spicy-paprika-500 hover:text-pearl-beige-50 transition">
                            {{ $qa['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Quick Add Agent Modal -->
    <div id="modal-add-division-agent" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-pearl-beige-50">Tambah AI di {{ $division->short_name }}</h2>
                <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('agents.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="division_id" value="{{ $division->id }}">
                <div><label class="block text-grey-olive-300 mb-1">Nama Agent</label><input type="text" name="name" required placeholder="Asisten {{ $division->short_name }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div><label class="block text-grey-olive-300 mb-1">Peran</label><input type="text" name="role_title" required placeholder="Spesialis Video Pendek" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div class="grid grid-cols-3 gap-3 items-end">
                    <div class="col-span-2"><label class="block text-grey-olive-300 mb-1">Deskripsi (Opsional)</label><input type="text" name="tagline" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Warna</label><input type="color" name="avatar_color" value="{{ $division->color_hex }}" class="h-9 w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-1 cursor-pointer"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Instruksi AI (Opsional)</label><textarea name="system_instruction" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('division_tool_output'))
        <div class="mb-6 rounded-2xl border border-dark-khaki-600/50 bg-dark-khaki-900 p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-pearl-beige-200">Hasil AI {{ $agent?->name }}</h3>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('division-tool-result').innerText)" class="text-xs font-semibold text-spicy-paprika-400 hover:underline cursor-pointer">Salin</button>
            </div>
            <div id="division-tool-result" class="whitespace-pre-line text-xs text-charcoal-brown-200 leading-relaxed">{{ session('division_tool_output') }}</div>
        </div>
    @endif

    @if($division->code === 'DIV-1')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2 space-y-5">
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Rancang Kampanye Lintas Divisi</h3>
                    <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                        @csrf
                        <input type="hidden" name="tool_type" value="coordinator_campaign">
                        <input type="hidden" name="submit_approval" value="1">
                        <div>
                            <label class="block text-grey-olive-300 mb-1">Tujuan Kampanye</label>
                            <input type="text" name="input_1" required placeholder="Promosi menu baru Ayam Bakar Madu" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-grey-olive-300 mb-1">Target Pelanggan</label>
                                <input type="text" name="input_2" placeholder="Mahasiswa & karyawan sekitar" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                            </div>
                            <div>
                                <label class="block text-grey-olive-300 mb-1">Periode & Anggaran</label>
                                <input type="text" name="input_3" placeholder="2 minggu, maks Rp350.000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                            </div>
                        </div>
                        <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
                            Rancang & Ajukan Persetujuan
                        </button>
                    </form>
                </div>

                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Progres 7 Divisi</h3>
                    <div class="space-y-3">
                        @foreach($extra['all_divisions'] ?? [] as $d)
                            @php $p = $d->total_tasks > 0 ? round(($d->completed_tasks / $d->total_tasks) * 100, 1) : 0; @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <a href="{{ route('divisions.show', $d->slug) }}" class="font-semibold text-pearl-beige-50 hover:text-spicy-paprika-400">{{ $d->short_name }}</a>
                                    <span class="font-mono text-grey-olive-300">{{ $d->completed_tasks }}/{{ $d->total_tasks }} ({{ $p }}%) @if($d->blocked_tasks > 0) • <span class="text-rose-400">{{ $d->blocked_tasks }} kendala</span> @endif</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $p }}%; background-color: {{ $d->color_hex }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <div class="rounded-2xl border border-rose-500/30 bg-charcoal-brown-900 p-5">
                    <h3 class="text-sm font-bold text-rose-300 mb-3">Tugas Terkendala ({{ ($extra['blocked_tasks'] ?? collect())->count() }})</h3>
                    @forelse($extra['blocked_tasks'] ?? [] as $bt)
                        <a href="{{ route('tasks.show', $bt) }}" class="block mb-2 last:mb-0 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 text-xs hover:border-rose-500 transition">
                            <p class="font-semibold text-pearl-beige-50">{{ $bt->code }} — {{ $bt->title }}</p>
                            @if($bt->notes)<p class="mt-0.5 text-[11px] text-rose-300">{{ $bt->notes }}</p>@endif
                        </a>
                    @empty
                        <p class="text-xs text-grey-olive-400">Tidak ada tugas terkendala.</p>
                    @endforelse
                </div>

                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 text-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-pearl-beige-50">USP & Kompetitor</h3>
                        <a href="{{ route('settings.project') }}" class="text-spicy-paprika-400 hover:underline">Edit</a>
                    </div>
                    <div>
                        <p class="font-semibold text-spicy-paprika-300">USP</p>
                        <p class="mt-0.5 text-grey-olive-300 leading-relaxed">{{ $profile?->usp ?: 'Belum diisi.' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-pearl-beige-300">Kompetitor</p>
                        <p class="mt-0.5 text-grey-olive-400 leading-relaxed">{{ $profile?->competitor_notes ?: 'Belum dicatat.' }}</p>
                    </div>
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-2')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">5 Content Pillar</h3>
                <div class="space-y-3 text-xs">
                    @foreach(\App\Models\Content::PILLARS as $pillarName => $pct)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-pearl-beige-50">{{ $pillarName }}</span>
                                <span class="font-mono text-grey-olive-400">{{ $pct }}% • {{ $extra['pillar_counts'][$pillarName] ?? 0 }}</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                                <div class="h-full rounded-full bg-pearl-beige-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Buat Caption Cepat</h3>
                    <a href="{{ route('content.studio') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Buka Studio →</a>
                </div>
                <form method="POST" action="{{ route('content.studio.generate') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @csrf
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Menu</label>
                        <input type="text" name="menu_name" list="menu-datalist" required placeholder="Nasi Ayam Geprek" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                        <datalist id="menu-datalist">@foreach($menus as $m)<option value="{{ $m->name }}">@endforeach</datalist>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Harga / Promo</label>
                        <input type="text" name="promo_info" placeholder="Rp15.000 — Diskon 15%" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="platform" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::PLATFORMS as $pl)<option value="{{ $pl }}">{{ $pl }}</option>@endforeach</select>
                        <select name="content_type" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::TYPES as $tp)<option value="{{ $tp }}">{{ $tp }}</option>@endforeach</select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="pillar" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(array_keys(\App\Models\Content::PILLARS) as $pil)<option value="{{ $pil }}">{{ $pil }}</option>@endforeach</select>
                        <select name="tone" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::TONES as $tk => $tl)<option value="{{ $tk }}">{{ $tl }}</option>@endforeach</select>
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Generate Caption</button>
                    </div>
                </form>
            </div>
        </div>

    @elseif($division->code === 'DIV-3')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Visual Brief Generator</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="visual_brief">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Menu / Produk</label>
                        <input type="text" name="input_1" required placeholder="Nasi Ayam Geprek Sambal Bawang" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <select name="input_2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                            <option value="Foto Menu Makanan">Foto Menu</option>
                            <option value="Poster Promosi Feed">Poster Feed</option>
                            <option value="Desain Story Instagram">Story Instagram</option>
                            <option value="Storyboard Reels / TikTok 15-30 Detik">Storyboard Reels/TikTok</option>
                            <option value="Banner GoFood / GrabFood">Banner Delivery</option>
                        </select>
                        <select name="input_3" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                            <option value="Instagram">Instagram</option>
                            <option value="TikTok">TikTok</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Website">Website</option>
                        </select>
                    </div>
                    <input type="text" name="input_4" placeholder="Nuansa desain (opsional)" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Buat Visual Brief</button>
                </form>
            </div>
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Galeri Aset</h3>
                    <a href="{{ route('media.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Kelola →</a>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @forelse($extra['media_assets'] ?? [] as $asset)
                        <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 text-xs">
                            <p class="font-semibold text-pearl-beige-50 truncate">{{ $asset->title }}</p>
                            <p class="text-[11px] text-grey-olive-400">{{ $asset->category }} • {{ $asset->formattedSize() }}</p>
                        </div>
                    @empty
                        <div class="col-span-2">
                            <x-empty-state icon="image" title="Belum ada aset visual" description="Unggah foto menu atau desain di Galeri Media.">
                                <a href="{{ route('media.index') }}" class="inline-block rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">Buka Galeri</a>
                            </x-empty-state>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-4')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Reply Assistant</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="reply_assistant">
                    <select name="input_2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                        <option value="WhatsApp">WhatsApp</option>
                        <option value="Instagram DM / Komentar">Instagram DM</option>
                        <option value="Ulasan Google Maps">Google Maps</option>
                    </select>
                    <textarea name="input_1" rows="3" required placeholder="Tempel pesan pelanggan..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2 font-semibold text-white hover:bg-emerald-500 cursor-pointer transition">Buat Balasan</button>
                </form>
            </div>
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Penanganan Komplain</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="complaint_handler">
                    <textarea name="input_1" rows="2" required placeholder="Keluhan pelanggan..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea>
                    <input type="text" name="input_2" placeholder="Solusi yang ditawarkan" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <button type="submit" class="w-full rounded-xl bg-rose-600 py-2 font-semibold text-white hover:bg-rose-500 cursor-pointer transition">Susun Respons</button>
                </form>
            </div>
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Draft Broadcast WA</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="broadcast_draft">
                    <input type="hidden" name="submit_approval" value="1">
                    <input type="text" name="input_1" required value="Pelanggan Inaktif > 30 Hari ({{ ($extra['inactive_customers'] ?? collect())->count() }})" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    <textarea name="input_2" rows="2" required placeholder="Penawaran sapaan..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></textarea>
                    <button type="submit" class="w-full rounded-xl border border-pearl-beige-500/40 bg-pearl-beige-700 py-2 font-semibold text-pearl-beige-50 hover:bg-pearl-beige-600 cursor-pointer transition">Buat Draft ke Approval</button>
                </form>
            </div>
        </div>
        <div class="mb-6 flex flex-wrap gap-3 text-xs">
            <a href="{{ route('customers.index') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2 font-semibold text-pearl-beige-50 hover:border-emerald-500 transition">Pelanggan & Inaktif ({{ ($extra['inactive_customers'] ?? collect())->count() }}) →</a>
            <a href="{{ route('orders.index') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2 font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 transition">Pesanan Online →</a>
        </div>

    @elseif($division->code === 'DIV-5')
        @if(($extra['low_roas_alerts'] ?? collect())->isNotEmpty())
            <div class="mb-5 rounded-2xl border border-rose-500/40 bg-rose-500/10 p-4 flex items-start gap-3 text-xs text-rose-200">
                <i data-lucide="alert-triangle" class="h-4 w-4 text-rose-400 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-bold text-rose-300">Peringatan ROAS &lt; 2x</p>
                    @foreach($extra['low_roas_alerts'] as $alertCamp)
                        <p class="mt-0.5"><strong>{{ $alertCamp->name }}</strong>: ROAS {{ $alertCamp->roas }}x ({{ $alertCamp->days_running }} hari). Evaluasi materi atau target audiens.</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Ad Copy Generator</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="ad_copy">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="input_1" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                            <option value="Meta Ads (IG & FB)">Meta Ads</option>
                            <option value="TikTok Ads">TikTok Ads</option>
                            <option value="Google Ads">Google Ads</option>
                        </select>
                        <input type="text" name="input_4" value="Rp40.000/hari (7 hari)" placeholder="Anggaran" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    </div>
                    <input type="text" name="input_2" required placeholder="Menu / promo yang diiklankan" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="text" name="input_3" value="Radius 3-5 km, usia 17-45 tahun, minat kuliner" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    <button type="submit" class="w-full rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 py-2 font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer transition">Generate Ad Copy</button>
                </form>
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Input Performa Iklan</h3>
                <form method="POST" action="{{ route('ads.campaigns.store') }}" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama Kampanye" class="col-span-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <select name="platform" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50"><option>Meta Ads</option><option>TikTok Ads</option><option>Google Ads</option></select>
                    <input type="number" name="budget" required placeholder="Budget (Rp)" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="spend" required placeholder="Spend (Rp)" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="revenue" required placeholder="Omzet (Rp)" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="impressions" required placeholder="Impresi" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="clicks" required placeholder="Klik" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="messages" required placeholder="Pesan" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="orders_count" required placeholder="Pesanan" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="number" name="days_running" required value="7" placeholder="Hari" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-3 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan</button>
                </form>
                <form method="POST" action="{{ route('ads.import-csv') }}" enctype="multipart/form-data" class="mt-3 pt-3 border-t border-charcoal-brown-800/75 flex items-center gap-2 text-xs">
                    @csrf
                    <input type="file" name="csv_file" accept=".csv,.txt" required class="flex-1 text-grey-olive-300 text-[11px]">
                    <button type="submit" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 font-semibold text-pearl-beige-50 hover:bg-charcoal-brown-800 cursor-pointer transition">Impor CSV</button>
                </form>
            </div>
        </div>

        <div class="mb-6 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-charcoal-brown-800 bg-charcoal-brown-950 text-[11px] text-grey-olive-400">
                        <tr>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Spend</th>
                            <th class="px-4 py-3">Omzet</th>
                            <th class="px-4 py-3">CTR</th>
                            <th class="px-4 py-3">CPC</th>
                            <th class="px-4 py-3">CPM</th>
                            <th class="px-4 py-3">Biaya/Pesan</th>
                            <th class="px-4 py-3">ROAS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-charcoal-brown-800/75 font-mono">
                        @forelse($extra['campaigns'] ?? [] as $c)
                            <tr class="{{ $c->needsEvaluationAlert() ? 'bg-rose-500/10' : '' }}">
                                <td class="px-4 py-3 font-sans">
                                    <p class="font-semibold text-pearl-beige-50">{{ $c->name }}</p>
                                    <p class="text-[11px] text-grey-olive-400">{{ $c->platform }} • {{ $c->days_running }} hari</p>
                                </td>
                                <td class="px-4 py-3 text-pearl-beige-300">Rp{{ number_format((float) $c->spend, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-emerald-300">Rp{{ number_format((float) $c->revenue, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-charcoal-brown-200">{{ $c->ctr }}%</td>
                                <td class="px-4 py-3 text-charcoal-brown-200">Rp{{ number_format($c->cpc, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-charcoal-brown-200">Rp{{ number_format($c->cpm, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-charcoal-brown-200">Rp{{ number_format($c->cost_per_message, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-bold {{ $c->roas >= 3 ? 'text-emerald-400' : ($c->needsEvaluationAlert() ? 'text-rose-400' : 'text-pearl-beige-300') }}">
                                    {{ $c->roas }}x
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-5 text-center font-sans text-grey-olive-400">Belum ada data kampanye.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($division->code === 'DIV-6')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Promosi & Loyalitas</h3>
                    <a href="{{ route('promotions.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Kelola →</a>
                </div>
                <div class="space-y-2 text-xs">
                    @foreach($extra['promotions'] ?? [] as $pr)
                        <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-pearl-beige-50">{{ $pr->title }}</p>
                                <p class="text-[11px] text-grey-olive-400">{{ $pr->promo_type }} • {{ $pr->channel }}</p>
                            </div>
                            <x-status-badge :status="$pr->status" />
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-pearl-beige-50">Mitra & Kolaborasi</h3>
                    <a href="{{ route('partnerships.index') }}" class="text-xs font-semibold text-spicy-paprika-400 hover:underline">Kelola →</a>
                </div>
                <div class="space-y-2 text-xs">
                    @foreach($extra['partners'] ?? [] as $pt)
                        <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-pearl-beige-50">{{ $pt->name }}</p>
                                <p class="text-[11px] text-grey-olive-400">{{ $pt->category }}</p>
                            </div>
                            <span class="text-[11px] font-medium text-pearl-beige-200">{{ ucfirst($pt->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-7')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">SEO Lokal & Google Maps</h3>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="seo_assistant">
                    <input type="text" name="input_1" required placeholder="Area lokasi / menu fokus" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <select name="input_2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                        <option value="Halaman Beranda & Menu Website">Beranda & Menu Website</option>
                        <option value="Optimasi Google Business Profile (Google Maps)">Google Business Profile</option>
                        <option value="Artikel Blog SEO Kuliner Lokal">Artikel Blog SEO</option>
                        <option value="Optimasi Link Bio Instagram & TikTok">Link Bio IG & TikTok</option>
                    </select>
                    <button type="submit" class="w-full rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 py-2 font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer transition">Rekomendasi SEO</button>
                </form>

                <form method="POST" action="{{ route('website.info.update') }}" class="mt-5 pt-4 border-t border-charcoal-brown-800/75 space-y-2.5 text-xs">
                    @csrf
                    @method('PUT')
                    <p class="font-bold text-pearl-beige-50">Info Website & Kata Kunci</p>
                    <input type="text" name="website_url" value="{{ $profile?->website_url }}" placeholder="URL Website" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="text" name="google_maps_url" value="{{ $profile?->google_maps_url }}" placeholder="URL Google Maps" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <input type="text" name="seo_keywords_text" value="{{ implode(', ', $profile?->seo_keywords ?? []) }}" placeholder="Kata kunci (pisahkan koma)" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan</button>
                </form>
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Trafik Website & Klik WA</h3>
                <form method="POST" action="{{ route('website.metrics.store') }}" class="grid grid-cols-2 gap-2.5 text-xs mb-4">
                    @csrf
                    <input type="date" name="recorded_date" value="{{ now()->toDateString() }}" required class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    <input type="number" name="visitors" required placeholder="Pengunjung" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <select name="traffic_source" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"><option>Google Search</option><option>Google Maps</option><option>Instagram Bio</option><option>TikTok Bio</option><option>Direct</option></select>
                    <input type="text" name="popular_page" value="/menu" required placeholder="Halaman" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                    <input type="number" name="whatsapp_clicks" required placeholder="Klik WA" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-3 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Catat</button>
                </form>

                <div class="divide-y divide-charcoal-brown-800/75 text-xs max-h-56 overflow-y-auto">
                    @forelse($extra['website_metrics'] ?? [] as $wm)
                        <div class="py-2 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-pearl-beige-50">{{ $wm->recorded_date->format('d M Y') }} • {{ $wm->traffic_source }}</p>
                                <p class="text-[11px] text-grey-olive-400">{{ $wm->popular_page }}</p>
                            </div>
                            <div class="text-right font-mono">
                                <span class="text-pearl-beige-200">{{ $wm->visitors }}</span>
                                <span class="block text-[11px] text-emerald-400">{{ $wm->whatsapp_clicks }} WA</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-grey-olive-400">Belum ada data trafik.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <!-- Division Tasks List -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5 flex items-center justify-between">
            <h3 class="text-sm font-bold text-pearl-beige-50">Tugas Divisi ({{ $tasks->count() }})</h3>
            <a href="{{ route('tasks.index', ['division' => $division->id]) }}" class="text-xs text-spicy-paprika-400 hover:underline">Kelola →</a>
        </div>
        <div class="divide-y divide-charcoal-brown-800/75">
            @foreach($tasks as $task)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-charcoal-brown-800/40">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('tasks.show', $task) }}" class="font-mono text-xs font-bold text-spicy-paprika-400 hover:underline">{{ $task->code }}</a>
                            <span class="text-[11px] text-grey-olive-400">M{{ $task->target_week }}</span>
                            <x-status-badge :status="$task->status" />
                        </div>
                        <a href="{{ route('tasks.show', $task) }}" class="mt-1 block text-xs font-semibold text-pearl-beige-50 hover:text-spicy-paprika-300">{{ $task->title }}</a>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($agent)
                            <a href="{{ route('agents.chat', ['agentSlug' => $agent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1 rounded-lg border border-dark-khaki-500/40 bg-dark-khaki-500/15 px-3 py-1.5 text-[11px] font-semibold text-pearl-beige-200 hover:bg-dark-khaki-700 hover:text-white transition">
                                <i data-lucide="sparkles" class="h-3 w-3"></i>
                                Bantu AI
                            </a>
                        @endif
                        <a href="{{ route('tasks.show', $task) }}" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-[11px] text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
