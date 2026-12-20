@extends('layouts.app')

@section('title', 'Tim AI Agent — Multi-Agent per Divisi')

@section('content')
    <x-page-header
        :title="'Tim AI Agent (' . $agents->count() . ' Agent di 7 Divisi)'"
        subtitle="Tambahkan beberapa AI Agent sesuai kebutuhan pada divisi mana saja. Setiap agent baru otomatis muncul di ruangan Kantor 3D dan ruang divisinya."
    >
        <button type="button" onclick="openAddAgentModal()" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Tambah AI Agent
        </button>
    </x-page-header>

    @include('partials.tabs-agents')

    <!-- Quick Division Filter Pills with Agent Counts -->
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs">
        <button type="button" onclick="filterAgentsByDiv('all', this)" class="div-filter-btn rounded-xl border border-spicy-paprika-500 bg-spicy-paprika-500/20 px-3.5 py-2 font-semibold text-pearl-beige-50 cursor-pointer">
            Semua ({{ $agents->count() }})
        </button>
        @foreach($divisions as $div)
            <button type="button" onclick="filterAgentsByDiv('{{ $div->id }}', this)" class="div-filter-btn inline-flex items-center gap-1.5 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 font-semibold text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">
                <span class="h-2 w-2 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                <span>{{ $div->short_name }}</span>
                <span class="rounded-full bg-charcoal-brown-800 px-1.5 py-0.5 font-mono text-[10px] text-spicy-paprika-300">{{ $div->aiAgents->count() }}</span>
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($agents as $agent)
            @php
                $divAgentCount = $divisions->firstWhere('id', $agent->division_id)?->aiAgents->count() ?? 1;
            @endphp
            <div data-division-id="{{ $agent->division_id }}" class="agent-card rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 flex flex-col justify-between gap-4 hover:border-spicy-paprika-500/60 transition">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-extrabold text-white" style="background-color: {{ $agent->avatar_color }}">
                                {{ strtoupper(substr($agent->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h2 class="text-sm font-bold text-pearl-beige-50 truncate">{{ $agent->name }}</h2>
                                    @if($agent->is_coordinator)
                                        <span class="shrink-0 rounded bg-spicy-paprika-500/20 border border-spicy-paprika-500/40 px-1.5 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">Lead</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-grey-olive-400 truncate">{{ $agent->division?->short_name }} • {{ $agent->role_title }}</p>
                            </div>
                        </div>
                        <x-status-badge :status="$agent->status" />
                    </div>

                    <p class="mt-3 text-xs text-grey-olive-300 leading-relaxed">{{ $agent->tagline }}</p>

                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach(array_slice($agent->quick_actions ?? [], 0, 2) as $qa)
                            <a href="{{ route('agents.chat', ['agentSlug' => $agent->slug, 'prompt' => $qa['prompt']]) }}" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/70 px-2.5 py-1 text-[11px] text-charcoal-brown-200 hover:border-spicy-paprika-500 hover:text-pearl-beige-50 transition">
                                ✨ {{ $qa['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-charcoal-brown-800/75 space-y-2.5">
                    <div class="flex items-center justify-between gap-2 text-[11px] text-grey-olive-400">
                        <form method="POST" action="{{ route('agents.status', $agent) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-1 text-[10px] text-charcoal-brown-200">
                                <option value="available" @selected($agent->status === 'available')>Available</option>
                                <option value="working" @selected($agent->status === 'working')>Working</option>
                                <option value="waiting_approval" @selected($agent->status === 'waiting_approval')>Waiting Approval</option>
                                <option value="offline" @selected($agent->status === 'offline')>Offline</option>
                            </select>
                        </form>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick='openEditAgentModal(@json($agent))' class="text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Edit</button>
                            @if($divAgentCount > 1)
                                <form method="POST" action="{{ route('agents.destroy', $agent) }}" onsubmit="return confirmFormSubmit(this, 'Hapus AI Agent?', 'Agent {{ $agent->name }} akan dihapus dari divisi ini.', 'Ya, Hapus')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('agents.chat', $agent->slug) }}" class="rounded-xl bg-spicy-paprika-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
                            Chat AI
                        </a>
                        <a href="{{ route('divisions.show', $agent->division->slug) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2 text-center text-xs font-semibold text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                            Ruang Divisi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Tambah AI Agent Baru -->
    <div id="modal-add-agent" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-base font-bold text-pearl-beige-50">Tambah AI Agent Baru</h2>
                    <p class="text-[11px] text-grey-olive-400">1 divisi dapat diisi beberapa AI Agent sesuai peran yang Anda butuhkan.</p>
                </div>
                <button type="button" onclick="document.getElementById('modal-add-agent').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('agents.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block font-semibold text-grey-olive-300 mb-1">Masukkan ke Divisi</label>
                    <select name="division_id" id="add_agent_division_id" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                        @foreach($divisions as $d)
                            <option value="{{ $d->id }}">{{ $d->code }} — {{ $d->name }} ({{ $d->aiAgents->count() }} agent saat ini)</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Nama AI Agent</label>
                        <input type="text" name="name" required placeholder="Contoh: TikTok Scriptwriter" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                    </div>
                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Spesialisasi / Peran</label>
                        <input type="text" name="role_title" required placeholder="Contoh: Penulis Naskah Video Pendek" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-grey-olive-300 mb-1">Deskripsi Singkat (Opsional)</label>
                        <input type="text" name="tagline" placeholder="Contoh: Membantu bikin ide & naskah TikTok viral harian" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                    </div>
                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Warna Karakter 3D</label>
                        <input type="color" name="avatar_color" value="#E0561F" class="h-10 w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-1 cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-grey-olive-300 mb-1">Tugas Utama (Opsional, pisahkan koma/baris baru)</label>
                    <textarea name="capabilities_text" rows="2" placeholder="Contoh: Membuat hook 3 detik TikTok, Naskah video menu promo, Ide konten tren kuliner" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-grey-olive-300 mb-1">Instruksi Sistem AI (Opsional — kosongkan agar dibuat otomatis)</label>
                    <textarea name="system_instruction" rows="3" placeholder="Biarkan kosong jika tidak ingin menulis prompt teknis; sistem otomatis menyusun instruksi bahasa Indonesia yang aman." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-agent').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan & Tambah ke Kantor 3D</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit AI Agent -->
    <div id="modal-edit-agent" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-pearl-beige-50">Edit Profil AI Agent</h2>
                <button type="button" onclick="document.getElementById('modal-edit-agent').classList.add('hidden')" class="text-grey-olive-400 hover:text-pearl-beige-50 cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form id="edit-agent-form" method="POST" action="" class="space-y-3.5">
                @csrf @method('PUT')
                <div>
                    <label class="block font-semibold text-grey-olive-300 mb-1">Divisi</label>
                    <select name="division_id" id="ea_division_id" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->name }}</option>@endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block font-semibold text-grey-olive-300 mb-1">Nama AI Agent</label><input type="text" name="name" id="ea_name" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block font-semibold text-grey-olive-300 mb-1">Spesialisasi / Peran</label><input type="text" name="role_title" id="ea_role_title" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div class="grid grid-cols-3 gap-3 items-end">
                    <div class="col-span-2"><label class="block font-semibold text-grey-olive-300 mb-1">Deskripsi Singkat</label><input type="text" name="tagline" id="ea_tagline" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block font-semibold text-grey-olive-300 mb-1">Warna</label><input type="color" name="avatar_color" id="ea_color" class="h-10 w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-1 cursor-pointer"></div>
                </div>
                <div><label class="block font-semibold text-grey-olive-300 mb-1">Instruksi Sistem AI</label><textarea name="system_instruction" id="ea_instruction" rows="4" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit-agent').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAddAgentModal(divisionId) {
        if (divisionId) {
            document.getElementById('add_agent_division_id').value = divisionId;
        }
        document.getElementById('modal-add-agent').classList.remove('hidden');
    }

    function openEditAgentModal(agent) {
        document.getElementById('edit-agent-form').action = `/agents/${agent.id}`;
        document.getElementById('ea_division_id').value = agent.division_id;
        document.getElementById('ea_name').value = agent.name;
        document.getElementById('ea_role_title').value = agent.role_title;
        document.getElementById('ea_tagline').value = agent.tagline || '';
        document.getElementById('ea_color').value = agent.avatar_color || '#E0561F';
        document.getElementById('ea_instruction').value = agent.system_instruction || '';
        document.getElementById('modal-edit-agent').classList.remove('hidden');
    }

    function filterAgentsByDiv(divId, btn) {
        document.querySelectorAll('.div-filter-btn').forEach(b => {
            b.className = 'div-filter-btn inline-flex items-center gap-1.5 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 font-semibold text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer';
        });
        btn.className = 'div-filter-btn inline-flex items-center gap-1.5 rounded-xl border border-spicy-paprika-500 bg-spicy-paprika-500/20 px-3.5 py-2 font-semibold text-pearl-beige-50 cursor-pointer';
        document.querySelectorAll('.agent-card').forEach(card => {
            const match = divId === 'all' || card.dataset.divisionId === String(divId);
            card.classList.toggle('hidden', !match);
        });
    }
</script>
@endpush
