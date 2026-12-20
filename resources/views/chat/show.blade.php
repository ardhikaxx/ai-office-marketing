@extends('layouts.app')

@section('title', 'AI Chat — ' . $agent->name)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 h-[calc(100vh-9.5rem)]">
        <!-- Left Sidebar: Switch Agent & Conversation History -->
        <div class="lg:col-span-3 flex flex-col rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="border-b border-charcoal-brown-800 p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-pearl-beige-50">Pilih AI Agent</span>
                    <form method="POST" action="{{ route('agents.chat.new', $agent->slug) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-spicy-paprika-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
                            <i data-lucide="plus" class="h-3 w-3"></i> Chat Baru
                        </button>
                    </form>
                </div>
                <select onchange="window.location.href=this.value" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs font-semibold text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                    @foreach($allAgents as $ag)
                        <option value="{{ route('agents.chat', $ag->slug) }}" @selected($ag->id === $agent->id)>
                            {{ $ag->name }} ({{ $ag->division?->short_name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 overflow-y-auto p-3 space-y-1.5">
                <p class="px-2 pb-1 text-[10px] font-semibold text-grey-olive-500">Riwayat Percakapan ({{ $conversations->count() }})</p>
                @foreach($conversations as $conv)
                    <a href="{{ route('chat.show', $conv) }}" class="block rounded-xl border px-3 py-2.5 text-xs transition {{ $conv->id === $conversation->id ? 'border-spicy-paprika-500/50 bg-spicy-paprika-500/15 text-pearl-beige-50' : 'border-transparent bg-charcoal-brown-950/60 text-grey-olive-300 hover:bg-charcoal-brown-800' }}">
                        <p class="font-semibold truncate">{{ $conv->title }}</p>
                        <p class="mt-0.5 text-[10px] text-grey-olive-400">{{ $conv->last_message_at?->diffForHumans() ?? 'Baru dibuat' }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Right Main Chat Area -->
        <div class="lg:col-span-9 flex flex-col rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <!-- Chat Header -->
            <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl text-sm font-extrabold text-white" style="background-color: {{ $agent->avatar_color }}">
                        {{ strtoupper(substr($agent->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-sm font-bold text-pearl-beige-50">{{ $agent->name }}</h1>
                            <x-status-badge :status="$agent->status" />
                        </div>
                        <p class="text-[11px] text-grey-olive-400">{{ $agent->division?->name }} • Memahami konteks proyek <strong class="text-charcoal-brown-200">{{ $project->name }}</strong> otomatis</p>
                    </div>
                </div>
                <a href="{{ route('divisions.show', $agent->division->slug) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-xs font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                    Ruang Divisi
                </a>
            </div>

            @if($linkedTask)
                <div class="border-b border-dark-khaki-600/40 bg-dark-khaki-900/90 px-5 py-2.5 flex items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <span class="font-mono font-bold text-pearl-beige-300">{{ $linkedTask->code }}</span>
                        <span class="text-pearl-beige-50 font-semibold ml-1">{{ $linkedTask->title }}</span>
                        <span class="block text-[11px] text-grey-olive-300">Output diharapkan: {{ $linkedTask->expected_output }}</span>
                    </div>
                    <a href="{{ route('tasks.show', $linkedTask) }}" class="shrink-0 rounded-lg border border-dark-khaki-500/50 bg-dark-khaki-700/70 px-2.5 py-1 text-[11px] font-semibold text-pearl-beige-100 hover:bg-dark-khaki-600 hover:text-white transition">Buka Tugas</a>
                </div>
            @endif

            <!-- Messages Stream -->
            <div id="chat-messages-box" class="flex-1 overflow-y-auto p-5 space-y-4">
                @if($messages->isEmpty())
                    <div class="mx-auto max-w-2xl py-6 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-lg font-extrabold text-white mb-3" style="background-color: {{ $agent->avatar_color }}">
                            {{ strtoupper(substr($agent->name, 0, 2)) }}
                        </div>
                        <h2 class="text-base font-bold text-pearl-beige-50">Halo! Saya {{ $agent->name }}</h2>
                        <p class="mt-1 text-xs text-grey-olive-400">{{ $agent->tagline }}</p>
                        <p class="mt-2 text-[11px] text-spicy-paprika-300">Tidak perlu prompt rumit — klik salah satu tombol cepat di bawah atau ketik instruksi bahasa sehari-hari.</p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-left">
                            @foreach($agent->quick_actions ?? [] as $qa)
                                <button type="button" onclick="setChatPrompt(@js($qa['prompt']))" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 text-xs hover:border-spicy-paprika-500 transition cursor-pointer">
                                    <span class="font-semibold text-pearl-beige-50 block">✨ {{ $qa['label'] }}</span>
                                    <span class="mt-0.5 text-[11px] text-grey-olive-400 line-clamp-2 block">{{ $qa['prompt'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @foreach($messages as $msg)
                    @if($msg->sender_type === 'user')
                        <div class="flex justify-end">
                            <div class="max-w-2xl rounded-2xl rounded-tr-sm bg-spicy-paprika-600 px-4 py-3 text-xs text-white leading-relaxed">
                                <p class="whitespace-pre-line">{{ $msg->content }}</p>
                                @if($msg->attachment_path)
                                    <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="mt-2 inline-flex items-center gap-1 rounded-lg bg-spicy-paprika-700/80 px-2.5 py-1 text-[11px] text-spicy-paprika-100 underline">
                                        <i data-lucide="paperclip" class="h-3 w-3"></i> Lampiran
                                    </a>
                                @endif
                                <span class="mt-1.5 block text-right text-[10px] text-spicy-paprika-100">{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold text-white" style="background-color: {{ $agent->avatar_color }}">
                                {{ strtoupper(substr($agent->name, 0, 2)) }}
                            </div>
                            <div class="flex-1 max-w-3xl rounded-2xl rounded-tl-sm border border-charcoal-brown-800 bg-charcoal-brown-950 p-4 text-xs text-charcoal-brown-200 leading-relaxed">
                                <div class="flex items-center justify-between gap-2 mb-2 text-[11px] text-grey-olive-400">
                                    <span class="font-semibold text-pearl-beige-50">{{ $agent->name }}</span>
                                    <span class="font-mono text-[10px]">{{ $msg->provider ? strtoupper($msg->provider) . ' • ' . $msg->model : '' }} • {{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <div id="msg-body-{{ $msg->id }}" class="whitespace-pre-line">{{ $msg->content }}</div>

                                <!-- Reusable Action Bar on Every AI Response -->
                                <div class="mt-3 pt-2.5 border-t border-charcoal-brown-800/75 flex flex-wrap items-center gap-2 text-[11px]">
                                    <button type="button" onclick="copyTextToClipboard(document.getElementById('msg-body-{{ $msg->id }}').innerText)" class="inline-flex items-center gap-1 rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">
                                        <i data-lucide="copy" class="h-3 w-3"></i> Salin
                                    </button>
                                    <button type="button" onclick="openSaveActionModal({{ $msg->id }}, 'save_content')" class="inline-flex items-center gap-1 rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-2.5 py-1 text-charcoal-brown-200 hover:border-spicy-paprika-500 cursor-pointer transition">
                                        <i data-lucide="bookmark-plus" class="h-3 w-3 text-dark-khaki-300"></i> Simpan ke Studio
                                    </button>
                                    <button type="button" onclick="openSaveActionModal({{ $msg->id }}, 'save_approval')" class="inline-flex items-center gap-1 rounded-lg border border-pearl-beige-400/35 bg-pearl-beige-500/12 px-2.5 py-1 text-pearl-beige-200 hover:bg-pearl-beige-500/20 cursor-pointer transition">
                                        <i data-lucide="shield-check" class="h-3 w-3"></i> Ajukan Approval
                                    </button>
                                    @if($linkedTask)
                                        <button type="button" onclick="openSaveActionModal({{ $msg->id }}, 'save_to_linked_task')" class="inline-flex items-center gap-1 rounded-lg border border-emerald-500/35 bg-emerald-500/10 px-2.5 py-1 text-emerald-300 hover:bg-emerald-500/20 cursor-pointer transition">
                                            <i data-lucide="check-square" class="h-3 w-3"></i> Simpan ke {{ $linkedTask->code }}
                                        </button>
                                    @else
                                        <button type="button" onclick="openSaveActionModal({{ $msg->id }}, 'create_task')" class="inline-flex items-center gap-1 rounded-lg border border-spicy-paprika-500/35 bg-spicy-paprika-500/12 px-2.5 py-1 text-spicy-paprika-300 hover:bg-spicy-paprika-500/20 cursor-pointer transition">
                                            <i data-lucide="list-plus" class="h-3 w-3"></i> Jadikan Tugas
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Chat Input Form -->
            <form method="POST" action="{{ route('chat.messages.store', $conversation) }}" enctype="multipart/form-data" onsubmit="document.getElementById('chat-send-btn').disabled = true; document.getElementById('chat-send-label').textContent = 'AI sedang bekerja...';" class="border-t border-charcoal-brown-800 bg-grey-olive-900 p-4">
                @csrf
                <div class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-end">
                    <div class="flex-1">
                        <textarea id="chat-input" name="content" rows="2" required placeholder="Ketik instruksi bahasa Indonesia sehari-hari untuk {{ $agent->name }}..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2.5 text-xs text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">{{ old('content', $prefillPrompt) }}</textarea>
                        <div class="mt-1.5 flex items-center justify-between text-[11px] text-grey-olive-400">
                            <label class="inline-flex items-center gap-1.5 cursor-pointer hover:text-pearl-beige-50">
                                <i data-lucide="paperclip" class="h-3.5 w-3.5"></i>
                                <span id="chat-file-label">Lampirkan file (opsional)</span>
                                <input type="file" name="attachment" class="hidden" onchange="document.getElementById('chat-file-label').textContent = this.files[0]?.name || 'Lampirkan file (opsional)'">
                            </label>
                            <span>AI memahami profil & menu {{ $project->name }} otomatis</span>
                        </div>
                    </div>
                    <button id="chat-send-btn" type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-spicy-paprika-600 px-5 py-3 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer shrink-0">
                        <i data-lucide="send" class="h-3.5 w-3.5"></i>
                        <span id="chat-send-label">Kirim</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit & Save AI Output -->
    <div id="modal-save-ai-output" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-xl rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <h2 id="save-modal-title" class="text-base font-bold text-pearl-beige-50 mb-3">Edit & Simpan Hasil AI</h2>
            <form id="save-ai-form" method="POST" action="" class="space-y-3">
                @csrf
                <input type="hidden" name="action_type" id="save_action_type">
                <div>
                    <label class="block text-grey-olive-300 mb-1">Judul Dokumen / Tugas / Approval</label>
                    <input type="text" name="title" id="save_title" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">
                </div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Isi Hasil (Anda dapat mengedit sebelum menyimpan)</label>
                    <textarea name="edited_content" id="save_edited_content" rows="8" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-save-ai-output').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const chatBox = document.getElementById('chat-messages-box');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    function setChatPrompt(text) {
        const input = document.getElementById('chat-input');
        input.value = text;
        input.focus();
    }

    function openSaveActionModal(messageId, actionType) {
        const body = document.getElementById('msg-body-' + messageId)?.innerText || '';
        const labels = {
            save_content: 'Simpan sebagai Draft Konten di Content Studio',
            save_approval: 'Ajukan Hasil ke Approval Center',
            create_task: 'Jadikan Tugas Baru di Proyek',
            save_to_linked_task: 'Simpan Draf ke Tugas Terkait',
        };
        document.getElementById('save-modal-title').textContent = labels[actionType] || 'Simpan Hasil AI';
        document.getElementById('save-ai-form').action = `/messages/${messageId}/action`;
        document.getElementById('save_action_type').value = actionType;
        document.getElementById('save_title').value = `Hasil {{ $agent->name }} — ${new Date().toLocaleDateString('id-ID')}`;
        document.getElementById('save_edited_content').value = body;
        document.getElementById('modal-save-ai-output').classList.remove('hidden');
    }
</script>
@endpush
