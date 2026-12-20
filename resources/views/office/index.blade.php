@extends('layouts.app')

@section('title', 'Kantor Virtual 3D')
@section('fullCanvas', true)

@push('head')
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.169.0/build/three.module.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.169.0/examples/jsm/"
    }
}
</script>
@endpush

@section('content')
<div class="relative h-[calc(100vh-6.25rem)] w-full overflow-hidden bg-charcoal-brown-950">
    <!-- Desktop / WebGL 3D Canvas Container -->
    <div id="office-3d-canvas-wrap" class="hidden md:block h-full w-full">
        <div class="flex h-full w-full items-center justify-center text-sm text-grey-olive-400">
            <div class="text-center">
                <div class="mx-auto mb-3 h-9 w-9 animate-spin rounded-full border-2 border-spicy-paprika-500 border-t-transparent"></div>
                <p>Membuka Kantor Virtual 3D...</p>
            </div>
        </div>
    </div>

    <!-- WebGL Fallback / Mobile Simple Card View -->
    <div id="office-fallback-2d" class="md:hidden h-full overflow-y-auto p-4 sm:p-6">
        <div class="mb-4 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-base font-bold text-pearl-beige-50">Kantor Virtual — Pilih Asisten AI</h1>
                <p id="fallback-reason-text" class="mt-0.5 text-xs text-grey-olive-400">Tampilan kartu sederhana agar lancar dan nyaman di layar kecil.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-try-3d-mobile" onclick="forceShow3D()" class="rounded-xl border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-3 py-1.5 text-xs font-semibold text-spicy-paprika-300 cursor-pointer">Mode 3D</button>
                <a href="{{ route('dashboard') }}" class="rounded-xl bg-spicy-paprika-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">Ringkasan</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            @foreach($divisions as $div)
                @php $agent = $div->aiAgent; @endphp
                <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-xs font-bold text-pearl-beige-50">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                {{ $agent?->name }}
                            </span>
                            @if($agent)<x-status-badge :status="$agent->status" />@endif
                        </div>
                        <p class="mt-1 text-xs text-grey-olive-400">{{ $div->name }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($agent)
                            <a href="{{ route('agents.chat', $agent->slug) }}" class="flex-1 rounded-xl bg-spicy-paprika-600 py-2 text-center text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">Chat AI</a>
                        @endif
                        <a href="{{ route('divisions.show', $div->slug) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2 text-xs text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Buka Ruang</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Minimal Top-Left Floating Toolbar -->
    <div id="hud-controls" class="hidden md:flex absolute top-4 left-4 z-20 flex-col gap-2">
        <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-charcoal-brown-800 bg-grey-olive-900/92 px-3.5 py-2 backdrop-blur-md">
            <span class="text-xs font-bold text-pearl-beige-50">{{ $officePayload['project']['name'] }}</span>
            <span class="text-charcoal-brown-600">•</span>
            <span class="font-mono text-xs text-spicy-paprika-400">{{ $officePayload['project']['completed_tasks'] }}/{{ $officePayload['project']['total_tasks'] }} selesai</span>
            <span class="text-charcoal-brown-600">|</span>
            <button type="button" id="btn-toggle-fpv" onclick="window.office3dApi?.toggleFirstPerson()" class="rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-2.5 py-1 text-xs font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white transition cursor-pointer">
                POV Orang Pertama
            </button>
            <button type="button" onclick="window.office3dApi?.setCameraView('isometric')" class="rounded-lg px-2 py-1 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer">Isometrik</button>
            <a href="{{ route('office.2d') }}" class="rounded-lg px-2 py-1 text-xs text-pearl-beige-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-100">Peta 2D</a>
            <button type="button" onclick="document.getElementById('hud-help-tip').classList.toggle('hidden')" class="rounded-lg px-2 py-1 text-xs text-grey-olive-400 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer" title="Panduan Kontrol">? Panduan</button>
        </div>

        <div id="fpv-active-banner" class="hidden items-center gap-2.5 self-start rounded-xl border border-emerald-500/40 bg-grey-olive-900/95 px-3.5 py-1.5 text-[11px] text-emerald-300 backdrop-blur-md">
            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span><strong>Mode Jalan First-Person:</strong> W/A/S/D jalan • Geser mouse / Panah kiri-kanan lihat sekitar • E buka ruangan • Esc keluar</span>
        </div>

        <div id="hud-help-tip" class="hidden max-w-sm rounded-2xl border border-charcoal-brown-800 bg-grey-olive-900/95 p-3.5 text-xs text-grey-olive-300 backdrop-blur-md space-y-2">
            <p class="font-semibold text-pearl-beige-50">Cara Menjelajahi Kantor 3D:</p>
            <ul class="space-y-1 text-[11px] text-grey-olive-400">
                <li>• Tekan <strong>W, A, S, D</strong> untuk langsung berjalan dalam <strong>First-Person POV</strong>.</li>
                <li>• <strong>Tahan & geser mouse</strong> (atau tekan <strong>Panah Kiri/Kanan</strong>) untuk menoleh ke sekeliling ruangan.</li>
                <li>• <strong>Klik ruangan</strong> atau tekan <strong>E</strong> di depan pintu untuk membuka AI Agent.</li>
                <li>• Tekan <strong>Esc</strong> atau klik <strong>Isometrik</strong> untuk kembali melihat seluruh kantor dari atas.</li>
            </ul>
            <div class="flex gap-1.5 pt-1">
                <button type="button" onclick="window.office3dApi?.setCameraView('first_person')" class="rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/20 px-2.5 py-1 text-[11px] text-spicy-paprika-200 cursor-pointer">First-Person POV</button>
                <button type="button" onclick="window.office3dApi?.setCameraView('follow')" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-[11px] text-pearl-beige-50 hover:bg-charcoal-brown-800 cursor-pointer">Ikuti Avatar</button>
                <button type="button" onclick="window.office3dApi?.setCameraView('top')" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-[11px] text-pearl-beige-50 hover:bg-charcoal-brown-800 cursor-pointer">Tampak Atas</button>
                <button type="button" onclick="window.office3dApi?.zoomBy(-4)" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2 py-1 text-[11px] text-pearl-beige-50 hover:bg-charcoal-brown-800 cursor-pointer">+</button>
                <button type="button" onclick="window.office3dApi?.zoomBy(4)" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2 py-1 text-[11px] text-pearl-beige-50 hover:bg-charcoal-brown-800 cursor-pointer">−</button>
            </div>
        </div>
    </div>

    <!-- Subtle Center Reticle Dot (Only visible in First-Person POV) -->
    <div id="fpv-crosshair" class="pointer-events-none hidden absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 h-2.5 w-2.5 rounded-full border border-pearl-beige-100/80 bg-spicy-paprika-400/60"></div>

    <!-- Compact Right-Side Quick Room Selector -->
    <div id="hud-room-list" class="hidden md:flex absolute top-4 right-4 z-20 flex-col w-56 rounded-2xl border border-charcoal-brown-800 bg-grey-olive-900/92 backdrop-blur-md overflow-hidden">
        <button type="button" onclick="document.getElementById('room-shortcut-items').classList.toggle('hidden')" class="flex items-center justify-between px-3.5 py-2.5 text-left hover:bg-charcoal-brown-800/60 cursor-pointer">
            <span class="flex items-center gap-2 text-xs font-bold text-pearl-beige-50">
                <i data-lucide="door-open" class="h-3.5 w-3.5 text-spicy-paprika-400"></i>
                Pilih Ruangan (7)
            </span>
            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-grey-olive-400"></i>
        </button>
        <div id="room-shortcut-items" class="border-t border-charcoal-brown-800 divide-y divide-charcoal-brown-800/70">
            @foreach($officePayload['rooms'] as $room)
                @php
                    $statusDot = match($room['agent']['status'] ?? 'available') {
                        'working' => 'bg-pearl-beige-300 animate-pulse',
                        'waiting_approval' => 'bg-dark-khaki-300',
                        'offline' => 'bg-grey-olive-500',
                        default => 'bg-emerald-400',
                    };
                @endphp
                <button type="button" onclick="window.office3dApi?.focusRoom('{{ $room['slug'] }}', true)" class="w-full flex items-center justify-between gap-2 px-3.5 py-2 text-left hover:bg-charcoal-brown-800 transition cursor-pointer">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="h-2 w-2 shrink-0 rounded-full" style="background-color: {{ $room['color_hex'] }}"></span>
                        <span class="text-xs font-medium text-pearl-beige-50 truncate">{{ ($room['agents_count'] ?? 1) > 1 ? $room['short_name'] : ($room['agent']['name'] ?? $room['short_name']) }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        @if(($room['agents_count'] ?? 1) > 1)
                            <span class="rounded-full bg-spicy-paprika-500/20 px-1.5 py-0.5 font-mono text-[9px] font-bold text-spicy-paprika-300">{{ $room['agents_count'] }} AI</span>
                        @endif
                        <span class="h-2 w-2 rounded-full {{ $statusDot }}" title="{{ $room['agent']['status_label'] ?? 'Available' }}"></span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Bottom-Center Proximity Prompt -->
    <div id="proximity-hud" class="hidden absolute bottom-6 left-1/2 -translate-x-1/2 z-20">
        <button type="button" onclick="window.office3dApi?.interactCurrent()" class="flex items-center gap-2.5 rounded-full border border-spicy-paprika-500/60 bg-grey-olive-900/95 px-5 py-2.5 text-xs font-semibold text-pearl-beige-50 shadow-2xl hover:bg-spicy-paprika-600 hover:text-white transition cursor-pointer backdrop-blur-md">
            <span class="rounded bg-spicy-paprika-500/30 px-2 py-0.5 font-mono text-[11px] text-spicy-paprika-200">E</span>
            <span id="proximity-hud-label">Masuk Ruangan</span>
        </button>
    </div>

    <!-- Clean Slide-Over Room & AI Agent Drawer -->
    <div id="room-drawer" class="hidden absolute top-4 right-4 bottom-4 z-30 w-full max-w-sm rounded-2xl border border-dark-khaki-700/80 bg-charcoal-brown-900/98 shadow-2xl backdrop-blur-md flex flex-col overflow-hidden">
        <div class="flex items-start justify-between gap-3 border-b border-charcoal-brown-800 p-5">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span id="drawer-color-dot" class="h-2.5 w-2.5 rounded-full bg-spicy-paprika-500"></span>
                    <span id="drawer-agent-status" class="rounded-full border px-2 py-0.5 text-[10px] font-semibold">Available</span>
                </div>
                <h2 id="drawer-agent-name" class="mt-1.5 text-lg font-bold text-pearl-beige-50">Strategist</h2>
                <p id="drawer-room-name" class="text-xs text-grey-olive-400">Strategy & Management</p>
            </div>
            <button type="button" onclick="closeRoomDrawer()" class="flex h-8 w-8 items-center justify-center rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-5">
            <!-- Multi-Agent Switcher inside Room Drawer -->
            <div id="drawer-agents-switcher-wrap">
                <div class="flex items-center justify-between mb-2">
                    <span id="drawer-agents-count-label" class="text-[11px] font-semibold text-grey-olive-400">AI Agent di Ruangan Ini</span>
                    <button type="button" onclick="openOfficeAddAgentModal()" class="text-[11px] font-semibold text-spicy-paprika-400 hover:underline cursor-pointer">+ Tambah AI</button>
                </div>
                <div id="drawer-agents-pills" class="flex flex-wrap gap-1.5"></div>
            </div>

            <p id="drawer-agent-tagline" class="text-xs text-grey-olive-300 leading-relaxed"></p>

            <!-- Plain-Indonesian Quick Action Buttons -->
            <div>
                <p class="text-xs font-bold text-pearl-beige-50 mb-2.5">Apa yang ingin Anda minta?</p>
                <div id="drawer-quick-actions" class="grid grid-cols-1 gap-2"></div>
            </div>

            <!-- Simple Division Progress -->
            <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3.5">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="text-grey-olive-300">Tugas Divisi</span>
                    <span id="drawer-task-summary" class="font-mono font-semibold text-spicy-paprika-400">0/0</span>
                </div>
                <div class="h-1.5 w-full rounded-full bg-charcoal-brown-800 overflow-hidden">
                    <div id="drawer-task-bar" class="h-full rounded-full bg-spicy-paprika-500 transition-all" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="border-t border-charcoal-brown-800 bg-grey-olive-900 p-4 grid grid-cols-2 gap-2.5">
            <a id="drawer-chat-link" href="#" class="flex items-center justify-center gap-2 rounded-xl bg-spicy-paprika-600 px-3 py-2.5 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
                <i data-lucide="message-square" class="h-4 w-4"></i>
                Mulai Chat AI
            </a>
            <a id="drawer-division-link" href="#" class="flex items-center justify-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2.5 text-xs font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 transition">
                Buka Ruang
            </a>
        </div>
    </div>

    <!-- Quick Add AI Agent Modal Directly Inside Office 3D -->
    <div id="modal-office-add-agent" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-base font-bold text-pearl-beige-50">Tambah AI Agent di Ruangan Ini</h2>
                    <p id="office-add-agent-div-label" class="text-[11px] text-grey-olive-400">Karakter & meja baru akan langsung tampil di kantor 3D.</p>
                </div>
                <button type="button" onclick="document.getElementById('modal-office-add-agent').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('agents.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="division_id" id="office_add_division_id">
                <div><label class="block text-grey-olive-300 mb-1">Nama AI Agent</label><input type="text" name="name" required placeholder="Contoh: TikTok Scriptwriter" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Keahlian / Peran</label><input type="text" name="role_title" required placeholder="Contoh: Spesialis Video Pendek" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div class="grid grid-cols-3 gap-3 items-end">
                    <div class="col-span-2"><label class="block text-grey-olive-300 mb-1">Deskripsi Singkat (Opsional)</label><input type="text" name="tagline" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Warna 3D</label><input type="color" name="avatar_color" id="office_add_color" value="#E0561F" class="h-9 w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-1 cursor-pointer"></div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-office-add-agent').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer">Tambahkan Agent</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    import { initOffice3D } from '{{ asset('js/office-3d.js') }}';

    const payload = @json($officePayload);
    const dashboardUrl = @json(route('dashboard'));
    const stateEndpoint = @json(route('office.state'));

    function statusBadgeStyle(status) {
        if (status === 'working') return 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35';
        if (status === 'waiting_approval') return 'bg-dark-khaki-500/20 text-dark-khaki-200 border-dark-khaki-400/40';
        if (status === 'offline') return 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30';
        return 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30';
    }

    let activeDrawerRoom = null;

    function renderDrawerAgent(room, agent) {
        document.getElementById('drawer-color-dot').style.backgroundColor = agent.avatar_color || room.color_hex;
        document.getElementById('drawer-agent-name').textContent = agent.name || room.short_name;
        document.getElementById('drawer-room-name').textContent = `${room.name} • ${agent.role_title || ''}`;

        const badge = document.getElementById('drawer-agent-status');
        badge.textContent = agent.status_label || 'Available';
        badge.className = `rounded-full border px-2 py-0.5 text-[10px] font-semibold ${statusBadgeStyle(agent.status)}`;

        document.getElementById('drawer-agent-tagline').textContent = agent.tagline || room.description;
        document.getElementById('drawer-chat-link').href = agent.chat_url || room.division_url;

        const qaWrap = document.getElementById('drawer-quick-actions');
        qaWrap.innerHTML = '';
        (agent.quick_actions || []).forEach((qa) => {
            const a = document.createElement('a');
            a.href = `${agent.chat_url}?prompt=${encodeURIComponent(qa.prompt)}`;
            a.className = 'flex items-center justify-between gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/65 px-4 py-3 text-xs font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 hover:bg-spicy-paprika-500/15 transition';
            a.innerHTML = `<span>${qa.label}</span><i data-lucide="arrow-right" class="h-3.5 w-3.5 text-spicy-paprika-400 shrink-0"></i>`;
            qaWrap.appendChild(a);
        });

        const pillsWrap = document.getElementById('drawer-agents-pills');
        pillsWrap.innerHTML = '';
        const list = (room.agents && room.agents.length > 0) ? room.agents : [agent];
        document.getElementById('drawer-agents-count-label').textContent = `AI Agent di Ruangan Ini (${list.length})`;
        list.forEach((ag) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            const selected = ag.slug === agent.slug;
            btn.className = selected
                ? 'inline-flex items-center gap-1.5 rounded-lg border border-spicy-paprika-500 bg-spicy-paprika-500/20 px-2.5 py-1 text-[11px] font-semibold text-pearl-beige-50 cursor-pointer'
                : 'inline-flex items-center gap-1.5 rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1 text-[11px] text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer';
            btn.innerHTML = `<span class="h-2 w-2 rounded-full" style="background-color:${ag.avatar_color || room.color_hex}"></span>${ag.name}`;
            btn.onclick = () => renderDrawerAgent(room, ag);
            pillsWrap.appendChild(btn);
        });

        if (window.lucide) window.lucide.createIcons();
    }

    function openRoomDrawer(room, preferredAgentSlug = null) {
        activeDrawerRoom = room;
        const drawer = document.getElementById('room-drawer');
        const list = (room.agents && room.agents.length > 0) ? room.agents : (room.agent ? [room.agent] : []);
        const selectedAgent = (preferredAgentSlug && list.find(a => a.slug === preferredAgentSlug)) || list[0] || {};

        document.getElementById('drawer-task-summary').textContent = `${room.stats.completed}/${room.stats.total} selesai (${room.stats.percent}%)`;
        document.getElementById('drawer-task-bar').style.width = `${room.stats.percent}%`;
        document.getElementById('drawer-division-link').href = room.division_url;

        renderDrawerAgent(room, selectedAgent);

        drawer.classList.remove('hidden');
        document.getElementById('hud-room-list')?.classList.add('md:hidden');
        document.getElementById('proximity-hud')?.classList.add('hidden');
    }

    window.openOfficeAddAgentModal = function () {
        if (!activeDrawerRoom) return;
        document.getElementById('office_add_division_id').value = activeDrawerRoom.id;
        document.getElementById('office_add_color').value = activeDrawerRoom.color_hex || '#E0561F';
        document.getElementById('office-add-agent-div-label').textContent = `Ruangan: ${activeDrawerRoom.name}. Karakter & meja baru langsung muncul di Kantor 3D.`;
        document.getElementById('modal-office-add-agent').classList.remove('hidden');
    };

    window.closeRoomDrawer = function () {
        document.getElementById('room-drawer')?.classList.add('hidden');
        document.getElementById('hud-room-list')?.classList.remove('md:hidden');
    };

    function showFallback(reason) {
        document.getElementById('office-3d-canvas-wrap')?.classList.add('hidden');
        document.getElementById('hud-controls')?.classList.add('hidden');
        document.getElementById('hud-room-list')?.classList.add('hidden');
        const fallback = document.getElementById('office-fallback-2d');
        fallback?.classList.remove('md:hidden');
        if (reason) {
            const txt = document.getElementById('fallback-reason-text');
            if (txt) txt.textContent = reason;
            document.getElementById('btn-try-3d-mobile')?.classList.add('hidden');
        }
    }

    let initialized = false;
    function boot3D() {
        if (initialized) return;
        initialized = true;
        window.office3dApi = initOffice3D({
            containerId: 'office-3d-canvas-wrap',
            payload,
            dashboardUrl,
            onWebGLUnsupported: () => showFallback('WebGL tidak tersedia di browser ini. Anda tetap bisa menjalankan seluruh fitur lewat mode kartu sederhana.'),
            onSelectRoom: (room, preferredAgentSlug) => openRoomDrawer(room, preferredAgentSlug),
            onCameraModeChange: (mode) => {
                const isFpv = mode === 'first_person';
                const btn = document.getElementById('btn-toggle-fpv');
                const banner = document.getElementById('fpv-active-banner');
                const crosshair = document.getElementById('fpv-crosshair');
                if (btn) {
                    btn.textContent = isFpv ? 'Keluar POV (Esc)' : 'POV Orang Pertama';
                    btn.className = isFpv
                        ? 'rounded-lg border border-emerald-500/50 bg-emerald-600/25 px-2.5 py-1 text-xs font-semibold text-emerald-200 hover:bg-emerald-600 hover:text-white transition cursor-pointer'
                        : 'rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-2.5 py-1 text-xs font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white transition cursor-pointer';
                }
                if (banner) {
                    banner.classList.toggle('hidden', !isFpv);
                    banner.classList.toggle('flex', isFpv);
                }
                crosshair?.classList.toggle('hidden', !isFpv);
            },
            onProximityChange: (target) => {
                const hud = document.getElementById('proximity-hud');
                const label = document.getElementById('proximity-hud-label');
                const drawerOpen = !document.getElementById('room-drawer')?.classList.contains('hidden');
                if (target && !drawerOpen) {
                    label.textContent = `Buka ${target.label}`;
                    hud.classList.remove('hidden');
                } else {
                    hud.classList.add('hidden');
                }
            },
        });
    }

    window.forceShow3D = function () {
        document.getElementById('office-fallback-2d')?.classList.add('hidden');
        document.getElementById('office-3d-canvas-wrap')?.classList.remove('hidden');
        document.getElementById('hud-controls')?.classList.remove('hidden');
        document.getElementById('hud-controls')?.classList.add('flex');
        boot3D();
        window.dispatchEvent(new Event('resize'));
    };

    if (window.innerWidth >= 768) {
        boot3D();
    }

    setInterval(async () => {
        if (!window.office3dApi) return;
        try {
            const res = await fetch(stateEndpoint, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                if (data.rooms) window.office3dApi.updateLiveRooms(data.rooms);
            }
        } catch (e) {}
    }, 20000);
</script>
@endpush
