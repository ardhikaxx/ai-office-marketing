@extends('layouts.app')

@section('title', $division->name . ' — ' . ($agent?->name ?? 'Divisi'))

@section('content')
    <x-page-header
        :title="$division->code . ': ' . $division->name"
        :subtitle="$division->room_label . ' • ' . $agents->count() . ' AI Agent aktif di divisi ini'"
        :simulation="$project->is_demo"
    >
        <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.remove('hidden')" class="inline-flex items-center gap-2 rounded-xl border border-blue-500/40 bg-blue-600/15 px-3.5 py-2 text-xs font-semibold text-blue-300 hover:bg-blue-600 hover:text-white transition cursor-pointer">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Tambah AI di Divisi Ini
        </button>
        @if($agent)
            <a href="{{ route('agents.chat', $agent->slug) }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-500 transition">
                <i data-lucide="message-square" class="h-4 w-4"></i>
                Chat {{ $agent->name }}
            </a>
        @endif
    </x-page-header>

    <!-- Compact 7-Division Switcher Bar -->
    <div class="mb-6 flex flex-wrap items-center gap-1.5 rounded-2xl border border-[#243253] bg-[#0D1426] p-1.5 text-xs">
        <a href="{{ route('agents.index') }}" class="rounded-xl px-3 py-1.5 font-medium text-slate-400 hover:bg-[#18233D] hover:text-white">← Semua AI</a>
        @foreach($sidebarDivisions ?? [] as $sd)
            <a href="{{ route('divisions.show', $sd->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 font-semibold transition {{ $sd->id === $division->id ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-[#18233D] hover:text-white' }}">
                <span class="h-2 w-2 rounded-full" style="background-color: {{ $sd->color_hex }}"></span>
                {{ $sd->short_name }}
            </a>
        @endforeach
    </div>

    <!-- All AI Agents inside This Division (Supports 1 or Many Agents!) -->
    <div class="mb-6 grid grid-cols-1 {{ $agents->count() > 1 ? 'md:grid-cols-2' : '' }} gap-4">
        @foreach($agents as $divAgent)
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-extrabold text-white" style="background-color: {{ $divAgent->avatar_color ?: $division->color_hex }}">
                            {{ strtoupper(substr($divAgent->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-white">{{ $divAgent->name }}</h2>
                                <x-status-badge :status="$divAgent->status" />
                                @if($divAgent->is_coordinator)
                                    <span class="rounded-full border border-blue-500/40 bg-blue-500/15 px-2 py-0.5 text-[10px] font-semibold text-blue-300">Project Lead</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-blue-300">{{ $divAgent->role_title }}</p>
                            <p class="mt-1 text-xs text-slate-300">{{ $divAgent->tagline }}</p>
                        </div>
                    </div>
                    @if($agents->count() > 1)
                        <form method="POST" action="{{ route('agents.destroy', $divAgent) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Agent?', 'AI Agent {{ $divAgent->name }} akan dihapus dari divisi ini.', 'Ya, Hapus')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[11px] text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                        </form>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-[#1E2B48]">
                    <a href="{{ route('agents.chat', $divAgent->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">
                        <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                        Chat {{ $divAgent->name }}
                    </a>
                    @foreach(array_slice($divAgent->quick_actions ?? [], 0, 3) as $qa)
                        <a href="{{ route('agents.chat', ['agentSlug' => $divAgent->slug, 'prompt' => $qa['prompt']]) }}" class="inline-flex items-center gap-1 rounded-xl border border-[#243253] bg-[#18233D] px-2.5 py-1.5 text-[11px] font-medium text-slate-200 hover:border-blue-500 hover:text-white transition">
                            ✨ {{ $qa['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Quick Add Agent Modal Pre-selected for This Division -->
    <div id="modal-add-division-agent" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-[#243253] bg-[#11182C] p-6 text-xs shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-base font-bold text-white">Tambah AI Agent di {{ $division->short_name }}</h2>
                    <p class="text-[11px] text-slate-400">Agent baru langsung muncul di ruang divisi ini & Kantor 3D.</p>
                </div>
                <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.add('hidden')" class="text-slate-400 hover:text-white cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('agents.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="division_id" value="{{ $division->id }}">
                <div><label class="block text-slate-300 mb-1">Nama AI Agent</label><input type="text" name="name" required placeholder="Contoh: Asisten {{ $division->short_name }} 2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Keahlian / Peran Khusus</label><input type="text" name="role_title" required placeholder="Contoh: Spesialis Video Pendek / Admin Malam" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div class="grid grid-cols-3 gap-3 items-end">
                    <div class="col-span-2"><label class="block text-slate-300 mb-1">Deskripsi Singkat (Opsional)</label><input type="text" name="tagline" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                    <div><label class="block text-slate-300 mb-1">Warna 3D</label><input type="color" name="avatar_color" value="{{ $division->color_hex }}" class="h-9 w-full rounded-xl border border-[#243253] bg-[#0D1426] p-1 cursor-pointer"></div>
                </div>
                <div><label class="block text-slate-300 mb-1">Instruksi Tambahan (Opsional — kosongkan untuk otomatis)</label><textarea name="system_instruction" rows="2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-division-agent').classList.add('hidden')" class="rounded-xl border border-[#243253] px-4 py-2 text-slate-300 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-500 cursor-pointer">Tambahkan Agent</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Division AI Tool Output Box (when a generator runs) -->
    @if(session('division_tool_output'))
        <div class="mb-6 rounded-2xl border border-violet-500/40 bg-[#11182C] p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-violet-300 flex items-center gap-2">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Hasil AI {{ $agent?->name }}
                </h3>
                <button type="button" onclick="copyTextToClipboard(document.getElementById('division-tool-result').innerText)" class="text-xs font-semibold text-blue-400 hover:underline cursor-pointer">Salin Hasil</button>
            </div>
            <div id="division-tool-result" class="whitespace-pre-line text-xs text-slate-200 leading-relaxed">{{ session('division_tool_output') }}</div>
        </div>
    @endif

    <!-- ================= TAILORED WORKSPACE PER DIVISION ================= -->

    @if($division->code === 'DIV-1')
        <!-- DIV-1: STRATEGIST (Project Lead Command Center) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2 space-y-5">
                <!-- Coordinator Campaign Launcher -->
                <div class="rounded-2xl border border-blue-500/35 bg-[#11182C] p-5">
                    <h3 class="text-sm font-bold text-white mb-1 flex items-center gap-2">
                        <i data-lucide="network" class="h-4 w-4 text-blue-400"></i>
                        Koordinator Kampanye Lintas Divisi (Strategist)
                    </h3>
                    <p class="text-xs text-slate-400 mb-4">Jelaskan tujuan kampanye (contoh: promosi menu baru atau naikkan omzet jam sepi). Strategist akan menyusun pembagian kerja untuk Content Planner, Creative Designer, Community Manager, dan Partnership Officer lalu mengirimkannya ke Approval Center.</p>
                    <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                        @csrf
                        <input type="hidden" name="tool_type" value="coordinator_campaign">
                        <input type="hidden" name="submit_approval" value="1">
                        <div>
                            <label class="block text-slate-300 mb-1">Tujuan Kampanye</label>
                            <input type="text" name="input_1" required placeholder="Contoh: Kampanye promosi menu baru Ayam Bakar Madu agar laku 50 porsi/minggu" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-slate-300 mb-1">Target Pelanggan</label>
                                <input type="text" name="input_2" placeholder="Mahasiswa & karyawan kantor sekitar" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                            </div>
                            <div>
                                <label class="block text-slate-300 mb-1">Periode / Estimasi Anggaran</label>
                                <input type="text" name="input_3" placeholder="2 minggu, budget maks Rp350.000" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                            </div>
                        </div>
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">
                            Rancang & Ajukan ke Approval Center
                        </button>
                    </form>
                </div>

                <!-- 7 Division Progress Overview -->
                <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                    <h3 class="text-sm font-bold text-white mb-4">Pengawasan Progres 7 Divisi</h3>
                    <div class="space-y-3">
                        @foreach($extra['all_divisions'] ?? [] as $d)
                            @php $p = $d->total_tasks > 0 ? round(($d->completed_tasks / $d->total_tasks) * 100, 1) : 0; @endphp
                            <div class="rounded-xl border border-[#243253] bg-[#0D1426] p-3">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <a href="{{ route('divisions.show', $d->slug) }}" class="font-semibold text-white hover:text-blue-400">{{ $d->code }} — {{ $d->name }} ({{ $d->aiAgent?->name }})</a>
                                    <span class="font-mono text-blue-300">{{ $d->completed_tasks }}/{{ $d->total_tasks }} ({{ $p }}%) @if($d->blocked_tasks > 0) • <span class="text-rose-400">{{ $d->blocked_tasks }} kendala</span> @endif</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-[#18233D] overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $p }}%; background-color: {{ $d->color_hex }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <!-- Blocked Tasks & Pending Approvals -->
                <div class="rounded-2xl border border-rose-500/30 bg-[#11182C] p-5">
                    <h3 class="text-sm font-bold text-rose-300 mb-3">Tugas Bermasalah / Terkendala ({{ ($extra['blocked_tasks'] ?? collect())->count() }})</h3>
                    @forelse($extra['blocked_tasks'] ?? [] as $bt)
                        <a href="{{ route('tasks.show', $bt) }}" class="block mb-2 last:mb-0 rounded-xl border border-[#243253] bg-[#0D1426] p-3 text-xs hover:border-rose-500">
                            <p class="font-semibold text-white">{{ $bt->code }} — {{ $bt->title }}</p>
                            <p class="mt-0.5 text-[11px] text-rose-300">{{ $bt->notes ?: 'Belum ada catatan kendala.' }}</p>
                        </a>
                    @empty
                        <p class="text-xs text-slate-400">Tidak ada tugas yang terkendala.</p>
                    @endforelse
                </div>

                <!-- USP & Competitor Card -->
                <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 text-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-white">USP & Riset Kompetitor</h3>
                        <a href="{{ route('settings.project') }}" class="text-blue-400 hover:underline">Edit</a>
                    </div>
                    <div>
                        <p class="font-semibold text-blue-300">Unique Selling Proposition (USP)</p>
                        <p class="mt-0.5 text-slate-300 leading-relaxed">{{ $profile?->usp ?: 'Belum diisi di Profil Usaha.' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-amber-300">Catatan Kompetitor</p>
                        <p class="mt-0.5 text-slate-400 leading-relaxed">{{ $profile?->competitor_notes ?: 'Belum ada riset kompetitor tercatat.' }}</p>
                    </div>
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-2')
        <!-- DIV-2: CONTENT PLANNER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-3">5 Content Pillar (Proporsi Dokumen)</h3>
                <div class="space-y-3 text-xs">
                    @foreach(\App\Models\Content::PILLARS as $pillarName => $pct)
                        <div class="rounded-xl border border-[#243253] bg-[#0D1426] p-3">
                            <div class="flex justify-between mb-1">
                                <span class="font-semibold text-white">{{ $pillarName }}</span>
                                <span class="font-mono text-violet-300">Target {{ $pct }}% • {{ $extra['pillar_counts'][$pillarName] ?? 0 }} konten</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-[#18233D] overflow-hidden">
                                <div class="h-full rounded-full bg-violet-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-white">Content Generator Cepat</h3>
                        <p class="text-xs text-slate-400">Formula wajib: Hook → Cerita/Manfaat → Penawaran → CTA → Hashtag.</p>
                    </div>
                    <a href="{{ route('content.studio') }}" class="rounded-xl bg-violet-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-500">Buka Content Studio Penuh</a>
                </div>
                <form method="POST" action="{{ route('content.studio.generate') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @csrf
                    <div>
                        <label class="block text-slate-300 mb-1">Nama Menu</label>
                        <input type="text" name="menu_name" list="menu-datalist" required placeholder="Nasi Ayam Geprek Sambal Bawang" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <datalist id="menu-datalist">@foreach($menus as $m)<option value="{{ $m->name }}">@endforeach</datalist>
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Harga & Promosi</label>
                        <input type="text" name="promo_info" placeholder="Rp15.000 — Happy Hour diskon 15%" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Platform & Format</label>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="platform" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(\App\Models\Content::PLATFORMS as $pl)<option value="{{ $pl }}">{{ $pl }}</option>@endforeach</select>
                            <select name="content_type" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(\App\Models\Content::TYPES as $tp)<option value="{{ $tp }}">{{ $tp }}</option>@endforeach</select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Content Pillar & Gaya Bahasa</label>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="pillar" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(array_keys(\App\Models\Content::PILLARS) as $pil)<option value="{{ $pil }}">{{ $pil }}</option>@endforeach</select>
                            <select name="tone" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">@foreach(\App\Models\Content::TONES as $tk => $tl)<option value="{{ $tk }}">{{ $tl }}</option>@endforeach</select>
                        </div>
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Generate Caption Siap Pakai</button>
                    </div>
                </form>
            </div>
        </div>

    @elseif($division->code === 'DIV-3')
        <!-- DIV-3: CREATIVE DESIGNER (Visual Brief Generator + Asset Gallery) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Visual Brief Generator (Creative Designer)</h3>
                <p class="text-xs text-slate-400 mb-4">Dapatkan panduan angle foto makanan, pencahayaan HP, komposisi, storyboard Reels/TikTok, dan brief poster promosi.</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="visual_brief">
                    <div>
                        <label class="block text-slate-300 mb-1">Menu yang Akan Difoto / Didesain</label>
                        <input type="text" name="input_1" required placeholder="Contoh: Nasi Ayam Geprek Sambal Bawang" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-300 mb-1">Jenis Konten Visual</label>
                            <select name="input_2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                                <option value="Foto Menu Makanan">Foto Menu Makanan</option>
                                <option value="Poster Promosi Feed">Poster Promosi Feed</option>
                                <option value="Desain Story Instagram">Desain Story Instagram</option>
                                <option value="Storyboard Reels / TikTok 15-30 Detik">Storyboard Reels / TikTok</option>
                                <option value="Banner GoFood / GrabFood">Banner GoFood / GrabFood</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-300 mb-1">Platform Tujuan</label>
                            <select name="input_3" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                                <option value="Instagram">Instagram</option>
                                <option value="TikTok">TikTok</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Website">Website / Banner</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Tema / Nuansa Desain</label>
                        <input type="text" name="input_4" placeholder="Contoh: Hangat menggugah selera, latar kayu gelap, teks harga besar jelas" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                    </div>
                    <button type="submit" class="rounded-xl bg-pink-600 px-5 py-2.5 font-semibold text-white hover:bg-pink-500 cursor-pointer">Buat Visual Brief & Simpan Draft</button>
                </form>
            </div>
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white">Galeri Aset Visual Terbaru</h3>
                    <a href="{{ route('media.index') }}" class="text-xs font-semibold text-blue-400 hover:underline">Upload & Kelola Semua Aset →</a>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @forelse($extra['media_assets'] ?? [] as $asset)
                        <div class="rounded-xl border border-[#243253] bg-[#0D1426] p-3 text-xs">
                            <p class="font-semibold text-white truncate">{{ $asset->title }}</p>
                            <p class="text-[11px] text-slate-400">{{ $asset->category }} • {{ $asset->formattedSize() }}</p>
                        </div>
                    @empty
                        <div class="col-span-2">
                            <x-empty-state icon="image" title="Belum ada file foto/poster" description="Unggah foto menu atau desain poster di halaman Media Assets.">
                                <a href="{{ route('media.index') }}" class="inline-block rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Buka Media Assets</a>
                            </x-empty-state>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-4')
        <!-- DIV-4: COMMUNITY MANAGER (Reply Assistant + Complaint Handler + Broadcast Draft) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Reply Assistant (WA / DM / Komentar)</h3>
                <p class="text-[11px] text-slate-400 mb-3">Tempel pesan pelanggan untuk mendapatkan balasan sopan dan ramah.</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="reply_assistant">
                    <select name="input_2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="WhatsApp">WhatsApp</option>
                        <option value="Instagram DM / Komentar">Instagram DM / Komentar</option>
                        <option value="Ulasan Google Maps">Ulasan Google Maps</option>
                    </select>
                    <textarea name="input_1" rows="3" required placeholder="Contoh: Kak, ayam geprek 15rb masih ready? Bisa antar ke jl. margonda?" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2 font-semibold text-white hover:bg-emerald-500 cursor-pointer">Buat Rekomendasi Balasan</button>
                </form>
            </div>
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Complaint Handler (Maaf → Solusi → Follow-up)</h3>
                <p class="text-[11px] text-slate-400 mb-3">Tangani keluhan pelanggan dengan tenang, profesional, dan solutif.</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="complaint_handler">
                    <textarea name="input_1" rows="2" required placeholder="Keluhan pelanggan (mis. pesanan datang dingin / sambal kurang)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea>
                    <input type="text" name="input_2" placeholder="Solusi yang disiapkan (mis. ganti porsi baru / voucher Rp10.000)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <button type="submit" class="w-full rounded-xl bg-rose-600 py-2 font-semibold text-white hover:bg-rose-500 cursor-pointer">Susun Respons Komplain</button>
                </form>
            </div>
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Draft Broadcast WA (Wajib Approval)</h3>
                <p class="text-[11px] text-slate-400 mb-3">AI hanya membuat rancangan pesan — tidak pernah mengirim otomatis.</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="broadcast_draft">
                    <input type="hidden" name="submit_approval" value="1">
                    <input type="text" name="input_1" required value="Pelanggan Inaktif > 30 Hari ({{ ($extra['inactive_customers'] ?? collect())->count() }} orang)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <textarea name="input_2" rows="2" required placeholder="Isi penawaran sapaan (mis. kangen sambal bawang, khusus minggu ini gratis es teh)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-amber-600 py-2 font-semibold text-white hover:bg-amber-500 cursor-pointer">Buat Draft & Kirim ke Approval</button>
                </form>
            </div>
        </div>
        <div class="mb-6 flex flex-wrap gap-3">
            <a href="{{ route('customers.index') }}" class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-xs font-semibold text-white hover:border-emerald-500">Kelola Pelanggan, Ulasan & Inaktif >30 Hari ({{ ($extra['inactive_customers'] ?? collect())->count() }}) →</a>
            <a href="{{ route('orders.index') }}" class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-xs font-semibold text-white hover:border-blue-500">Pencatatan Pesanan Online & WA →</a>
        </div>

    @elseif($division->code === 'DIV-5')
        <!-- DIV-5: ADS SPECIALIST (Ad Copy Generator + Performance Analyzer + ROAS < 2 Alert + CSV Import) -->
        @if(($extra['low_roas_alerts'] ?? collect())->isNotEmpty())
            <div class="mb-5 rounded-2xl border border-rose-500/40 bg-rose-500/10 p-4 flex items-start gap-3 text-xs text-rose-200">
                <i data-lucide="alert-triangle" class="h-5 w-5 text-rose-400 shrink-0"></i>
                <div>
                    <p class="font-bold text-rose-300">Peringatan ROAS di Bawah 2x Selama >= 7 Hari!</p>
                    @foreach($extra['low_roas_alerts'] as $alertCamp)
                        <p class="mt-0.5">Kampanye <strong>{{ $alertCamp->name }}</strong> mencatat ROAS <strong>{{ $alertCamp->roas }}x</strong> selama {{ $alertCamp->days_running }} hari (acuan sehat >= 3x). Segera evaluasi materi kreatif (coba video vs foto) atau perbaiki audiens!</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Ad Copy Generator -->
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Ad Copy & A/B Testing Generator</h3>
                <p class="text-[11px] text-slate-400 mb-3">Referensi audiens awal: radius 3–5 km, usia 17–45 tahun, minat kuliner (dapat Anda ubah).</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="ad_copy">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="input_1" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                            <option value="Meta Ads (IG & FB)">Meta Ads (IG & FB)</option>
                            <option value="TikTok Ads">TikTok Ads</option>
                            <option value="Google Ads">Google Ads</option>
                        </select>
                        <input type="text" name="input_4" value="Rp40.000/hari (7 hari)" placeholder="Anggaran iklan" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    </div>
                    <input type="text" name="input_2" required placeholder="Menu / Promo yang diiklankan (mis. Nasi Ayam Geprek Rp15.000)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="text" name="input_3" value="Radius 3-5 km sekitar warung, usia 17-45 tahun, minat kuliner & makanan pedas" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <button type="submit" class="w-full rounded-xl bg-amber-600 py-2.5 font-semibold text-white hover:bg-amber-500 cursor-pointer">Generate Ad Copy & Saran A/B Testing</button>
                </form>
            </div>

            <!-- Input Manual & CSV Import Campaign Performance -->
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">Input Manual Performa Iklan / Impor CSV</h3>
                <p class="text-[11px] text-slate-400 mb-3">CTR, CPC, CPM, Biaya/Pesan, dan ROAS dihitung otomatis.</p>
                <form method="POST" action="{{ route('ads.campaigns.store') }}" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama Kampanye" class="col-span-2 rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <select name="platform" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white"><option>Meta Ads</option><option>TikTok Ads</option><option>Google Ads</option></select>
                    <input type="number" name="budget" required placeholder="Budget (Rp)" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="spend" required placeholder="Biaya Spend (Rp)" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="revenue" required placeholder="Omzet Iklan (Rp)" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="impressions" required placeholder="Impresi" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="clicks" required placeholder="Klik" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="messages" required placeholder="Pesan Masuk" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="orders_count" required placeholder="Pesanan" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="days_running" required value="7" placeholder="Hari Jalan" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <button type="submit" class="rounded-xl bg-blue-600 px-3 py-2 font-semibold text-white hover:bg-blue-500 cursor-pointer">Simpan Iklan</button>
                </form>
                <form method="POST" action="{{ route('ads.import-csv') }}" enctype="multipart/form-data" class="mt-3 pt-3 border-t border-[#1E2B48] flex items-center gap-2 text-xs">
                    @csrf
                    <input type="file" name="csv_file" accept=".csv,.txt" required class="flex-1 text-slate-300 text-[11px]">
                    <button type="submit" class="rounded-lg border border-[#243253] bg-[#18233D] px-3 py-1.5 font-semibold text-white cursor-pointer">Impor CSV</button>
                </form>
            </div>
        </div>

        <!-- Campaigns Table -->
        <div class="mb-6 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[#243253] bg-[#0D1426] text-[11px] text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Kampanye & Platform</th>
                            <th class="px-4 py-3">Spend</th>
                            <th class="px-4 py-3">Omzet</th>
                            <th class="px-4 py-3">CTR</th>
                            <th class="px-4 py-3">CPC</th>
                            <th class="px-4 py-3">CPM</th>
                            <th class="px-4 py-3">Biaya/Pesan</th>
                            <th class="px-4 py-3">ROAS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1E2B48] font-mono">
                        @forelse($extra['campaigns'] ?? [] as $c)
                            <tr class="{{ $c->needsEvaluationAlert() ? 'bg-rose-500/10' : '' }}">
                                <td class="px-4 py-3 font-sans">
                                    <p class="font-semibold text-white">{{ $c->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $c->platform }} • {{ $c->days_running }} hari • {{ $c->ab_variant ?: $c->ad_format }}</p>
                                </td>
                                <td class="px-4 py-3 text-amber-300">Rp{{ number_format((float) $c->spend, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-emerald-300">Rp{{ number_format((float) $c->revenue, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $c->ctr }}%</td>
                                <td class="px-4 py-3">Rp{{ number_format($c->cpc, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">Rp{{ number_format($c->cpm, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">Rp{{ number_format($c->cost_per_message, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-bold {{ $c->roas >= 3 ? 'text-emerald-400' : ($c->needsEvaluationAlert() ? 'text-rose-400' : 'text-amber-300') }}">
                                    {{ $c->roas }}x
                                    @if($c->needsEvaluationAlert()) <span class="block font-sans text-[10px] text-rose-300">Evaluasi!</span> @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-5 text-center font-sans text-slate-400">Belum ada data kampanye iklan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($division->code === 'DIV-6')
        <!-- DIV-6: PARTNERSHIP OFFICER -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white">Promosi Aktif & Program Loyalitas</h3>
                    <a href="{{ route('promotions.index') }}" class="text-xs font-semibold text-cyan-300 hover:underline">Kelola Promosi & Loyalitas →</a>
                </div>
                <div class="space-y-2.5 text-xs">
                    @foreach($extra['promotions'] ?? [] as $pr)
                        <div class="rounded-xl border border-[#243253] bg-[#0D1426] p-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-white">{{ $pr->title }}</p>
                                <p class="text-[11px] text-slate-400">{{ $pr->promo_type }} • {{ $pr->channel }}</p>
                            </div>
                            <x-status-badge :status="$pr->status" />
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white">Pipeline Mitra & Kolaborasi</h3>
                    <a href="{{ route('partnerships.index') }}" class="text-xs font-semibold text-cyan-300 hover:underline">Kelola Semua Mitra →</a>
                </div>
                <div class="space-y-2.5 text-xs">
                    @foreach($extra['partners'] ?? [] as $pt)
                        <div class="rounded-xl border border-[#243253] bg-[#0D1426] p-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-white">{{ $pt->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $pt->category }} • Biaya Rp{{ number_format((float) $pt->collaboration_cost, 0, ',', '.') }}</p>
                            </div>
                            <span class="rounded-full bg-[#18233D] px-2.5 py-0.5 text-[11px] text-cyan-300">{{ ucfirst($pt->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    @elseif($division->code === 'DIV-7')
        <!-- DIV-7: WEB ADMIN (SEO Assistant + Website Info/Link Bio + Traffic Tracker) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-1">SEO Lokal & Google Business Profile Assistant</h3>
                <p class="text-[11px] text-slate-400 mb-3">Dapatkan kata kunci lokal, judul halaman, meta description, dan tips konversi tombol WhatsApp.</p>
                <form method="POST" action="{{ route('divisions.ai-tool', $division->slug) }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="tool_type" value="seo_assistant">
                    <input type="text" name="input_1" required placeholder="Area lokasi / menu fokus (mis. Ayam Geprek dekat Margonda Depok)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <select name="input_2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        <option value="Halaman Beranda & Menu Website">Halaman Beranda & Menu Website</option>
                        <option value="Optimasi Google Business Profile (Google Maps)">Optimasi Google Business Profile</option>
                        <option value="Artikel Blog SEO Kuliner Lokal">Artikel Blog SEO Kuliner Lokal</option>
                        <option value="Optimasi Link Bio Instagram & TikTok">Optimasi Link Bio IG & TikTok</option>
                    </select>
                    <button type="submit" class="w-full rounded-xl bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-500 cursor-pointer">Minta Rekomendasi SEO Lokal</button>
                </form>

                <!-- Manage Website URL, SEO Keywords & Link Bio -->
                <form method="POST" action="{{ route('website.info.update') }}" class="mt-5 pt-4 border-t border-[#1E2B48] space-y-2.5 text-xs">
                    @csrf
                    @method('PUT')
                    <p class="font-bold text-white">Pengaturan Website, Kata Kunci SEO & Link Bio</p>
                    <input type="text" name="website_url" value="{{ $profile?->website_url }}" placeholder="URL Website Warung" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="text" name="google_maps_url" value="{{ $profile?->google_maps_url }}" placeholder="URL Google Business Profile / Maps" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="text" name="seo_keywords_text" value="{{ implode(', ', $profile?->seo_keywords ?? []) }}" placeholder="Kata kunci lokal (pisahkan dengan koma)" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-500 cursor-pointer">Simpan Info Website & SEO</button>
                </form>
            </div>

            <!-- Website Visitor & WhatsApp Click Tracker -->
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <h3 class="text-sm font-bold text-white mb-3">Pencatatan Pengunjung Website & Klik WhatsApp</h3>
                <form method="POST" action="{{ route('website.metrics.store') }}" class="grid grid-cols-2 gap-2.5 text-xs mb-4">
                    @csrf
                    <input type="date" name="recorded_date" value="{{ now()->toDateString() }}" required class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="visitors" required placeholder="Jumlah Pengunjung" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <select name="traffic_source" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"><option>Google Search</option><option>Google Maps</option><option>Instagram Bio</option><option>TikTok Bio</option><option>Direct</option></select>
                    <input type="text" name="popular_page" value="/menu" required placeholder="Halaman Populer" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <input type="number" name="whatsapp_clicks" required placeholder="Klik WhatsApp" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                    <button type="submit" class="rounded-xl bg-blue-600 px-3 py-2 font-semibold text-white hover:bg-blue-500 cursor-pointer">Catat Trafik</button>
                </form>

                <div class="divide-y divide-[#1E2B48] text-xs max-h-56 overflow-y-auto">
                    @forelse($extra['website_metrics'] ?? [] as $wm)
                        <div class="py-2 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-white">{{ $wm->recorded_date->format('d M Y') }} • {{ $wm->traffic_source }}</p>
                                <p class="text-[11px] text-slate-400">Halaman populer: {{ $wm->popular_page }}</p>
                            </div>
                            <div class="text-right font-mono">
                                <span class="text-indigo-300">{{ $wm->visitors }} pengunjung</span>
                                <span class="block text-[11px] text-emerald-400">{{ $wm->whatsapp_clicks }} klik WA</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-slate-400">Belum ada data trafik website tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <!-- Division Tasks List (All tasks belonging to this division) -->
    <div class="rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
        <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5 flex items-center justify-between">
            <h3 class="text-sm font-bold text-white">Daftar Tugas {{ $division->name }} ({{ $tasks->count() }} Tugas)</h3>
            <a href="{{ route('tasks.index', ['division' => $division->id]) }}" class="text-xs text-blue-400 hover:underline">Kelola di My Tasks →</a>
        </div>
        <div class="divide-y divide-[#1E2B48]">
            @foreach($tasks as $task)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-[#18233D]/40">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('tasks.show', $task) }}" class="font-mono text-xs font-bold text-blue-400 hover:underline">{{ $task->code }}</a>
                            <span class="text-[11px] text-slate-400">Minggu {{ $task->target_week }} • {{ $task->frequency }}</span>
                            <x-status-badge :status="$task->status" />
                        </div>
                        <a href="{{ route('tasks.show', $task) }}" class="mt-1 block text-xs font-semibold text-white hover:text-blue-300">{{ $task->title }}</a>
                        <p class="text-[11px] text-slate-400">Output: {{ $task->expected_output }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($agent)
                            <a href="{{ route('agents.chat', ['agentSlug' => $agent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1 rounded-lg border border-violet-500/40 bg-violet-600/15 px-3 py-1.5 text-[11px] font-semibold text-violet-200 hover:bg-violet-600 hover:text-white">
                                <i data-lucide="sparkles" class="h-3 w-3"></i>
                                Bantu Saya dengan AI
                            </a>
                        @endif
                        <a href="{{ route('tasks.show', $task) }}" class="rounded-lg border border-[#243253] bg-[#18233D] px-3 py-1.5 text-[11px] text-slate-200">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
