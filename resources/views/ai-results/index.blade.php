@extends('layouts.app')

@section('title', 'Hasil Kerja AI')

@section('content')
    <x-page-header
        title="Hasil Kerja AI"
        subtitle="Kumpulan draf tugas dan riwayat output dari tim AI."
    >
        <a href="{{ route('agents.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
            <i data-lucide="bot" class="h-4 w-4"></i>
            Chat Tim AI
        </a>
    </x-page-header>

    @include('partials.tabs-tasks')

    <!-- Filter by AI Agent -->
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('ai-results.index') }}" class="rounded-xl border px-3.5 py-1.5 font-semibold transition {{ ! $agentFilter ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">
            Semua
        </a>
        @foreach($agents as $ag)
            <a href="{{ route('ai-results.index', ['agent_id' => $ag->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 font-medium transition {{ $agentFilter === $ag->id ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">
                <span class="h-2 w-2 rounded-full" style="background-color: {{ $ag->avatar_color }}"></span>
                {{ $ag->name }}
            </a>
        @endforeach
    </div>

    <!-- Section 1: Hasil Tugas dari AI -->
    <div class="mb-8">
        <h2 class="text-sm font-bold text-pearl-beige-50 mb-3">
            Draf Tugas ({{ $tasksWithAi->count() }})
        </h2>

        @if($tasksWithAi->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($tasksWithAi as $task)
                    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-mono font-bold text-spicy-paprika-400">{{ $task->code }}</span>
                                    <span class="text-grey-olive-400">• {{ $task->aiAgent?->name ?? 'AI Agent' }}</span>
                                </div>
                                <x-status-badge :status="$task->status" />
                            </div>

                            <a href="{{ route('tasks.show', $task) }}" class="text-sm font-bold text-pearl-beige-50 hover:text-spicy-paprika-300 block">
                                {{ $task->title }}
                            </a>
                            <p class="mt-0.5 text-[11px] text-grey-olive-400">{{ $task->division?->short_name }} • {{ $task->updated_at->diffForHumans() }}</p>

                            <div id="task-ai-output-{{ $task->id }}" class="mt-3 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3.5 text-xs text-charcoal-brown-200 whitespace-pre-line line-clamp-5 leading-relaxed">{{ $task->ai_draft_output }}</div>
                        </div>

                        <div class="pt-3 border-t border-charcoal-brown-800/75 flex flex-wrap items-center gap-2 text-xs">
                            <button type="button" onclick="openAiPreview(@js($task->code . ' — ' . $task->title), @js($task->aiAgent?->name ?? 'AI Agent'), document.getElementById('task-ai-output-{{ $task->id }}').innerText, @js(route('tasks.show', $task)))" class="rounded-xl bg-spicy-paprika-600 px-3 py-1.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
                                Baca
                            </button>
                            <button type="button" onclick="copyTextToClipboard(document.getElementById('task-ai-output-{{ $task->id }}').innerText, 'Hasil AI berhasil disalin!')" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">
                                Salin
                            </button>
                            <a href="{{ route('tasks.show', $task) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                                Edit
                            </a>
                            @if($task->status !== 'selesai')
                                <form method="POST" action="{{ route('tasks.status', $task) }}" class="ml-auto">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-3 py-1.5 font-semibold text-emerald-300 hover:bg-emerald-600 hover:text-white cursor-pointer transition">
                                        Selesai
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="sparkles" title="Belum ada draf tugas AI" description="Buka Daftar Tugas lalu klik Bantu AI pada tugas mana saja.">
                <a href="{{ route('tasks.index') }}" class="inline-block rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">Buka Daftar Tugas</a>
            </x-empty-state>
        @endif
    </div>

    <!-- Section 2: Riwayat Output Lainnya -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5">
            <h2 class="text-sm font-bold text-pearl-beige-50">Riwayat Output Lainnya</h2>
        </div>

        <div class="divide-y divide-charcoal-brown-800/75">
            @forelse($aiRuns as $run)
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 hover:bg-charcoal-brown-800/40">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-grey-olive-400 mb-1">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-pearl-beige-100">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $run->aiAgent?->avatar_color ?? '#E0561F' }}"></span>
                                {{ $run->aiAgent?->name ?? 'AI Agent' }}
                            </span>
                            <span>•</span>
                            <span>{{ ucwords(strtolower(str_replace('_', ' ', $run->action_type))) }}</span>
                            @if($run->task)
                                <span>•</span>
                                <a href="{{ route('tasks.show', $run->task) }}" class="font-mono font-semibold text-spicy-paprika-300 hover:underline">{{ $run->task->code }}</a>
                            @endif
                            <span>• {{ $run->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs font-semibold text-pearl-beige-50">{{ $run->prompt_summary }}</p>
                        <p id="run-text-{{ $run->id }}" class="mt-1 text-xs text-grey-olive-400 line-clamp-2 whitespace-pre-line">{{ $run->response_text }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 text-xs">
                        <button type="button" onclick="openAiPreview(@js($run->prompt_summary), @js(($run->aiAgent?->name ?? 'AI Agent') . ' • ' . $run->created_at->format('d M Y H:i')), document.getElementById('run-text-{{ $run->id }}').innerText, @js($run->task ? route('tasks.show', $run->task) : ($run->conversation ? route('chat.show', $run->conversation) : route('agents.index'))))" class="rounded-xl border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-3 py-1.5 font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">
                            Lihat
                        </button>
                        <button type="button" onclick="copyTextToClipboard(document.getElementById('run-text-{{ $run->id }}').innerText, 'Hasil AI disalin!')" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">
                            Salin
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-grey-olive-400">Belum ada riwayat output AI lainnya.</div>
            @endforelse
        </div>

        @if($aiRuns->hasPages())
            <div class="border-t border-charcoal-brown-800 px-5 py-3">{{ $aiRuns->links() }}</div>
        @endif
    </div>

    <!-- Clean Full-Text Preview Modal -->
    <div id="modal-ai-preview" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-2xl rounded-2xl border border-dark-khaki-700/80 bg-charcoal-brown-900 shadow-2xl flex flex-col max-h-[85vh] overflow-hidden">
            <div class="flex items-start justify-between gap-3 border-b border-charcoal-brown-800 p-5">
                <div>
                    <p id="preview-meta" class="text-xs font-semibold text-pearl-beige-300"></p>
                    <h3 id="preview-title" class="mt-0.5 text-base font-bold text-pearl-beige-50"></h3>
                </div>
                <button type="button" onclick="document.getElementById('modal-ai-preview').classList.add('hidden')" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-800/75 p-1.5 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div id="preview-body" class="flex-1 overflow-y-auto p-5 text-xs sm:text-sm text-charcoal-brown-200 whitespace-pre-line leading-relaxed bg-charcoal-brown-950"></div>
            <div class="border-t border-charcoal-brown-800 bg-charcoal-brown-900 px-5 py-3.5 flex items-center justify-between gap-2 text-xs">
                <button type="button" onclick="copyTextToClipboard(document.getElementById('preview-body').innerText, 'Hasil AI berhasil disalin!')" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-4 py-2 font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 cursor-pointer transition">
                    Salin Semua Teks
                </button>
                <div class="flex items-center gap-2">
                    <a id="preview-link" href="#" class="rounded-xl bg-spicy-paprika-600 px-4 py-2 font-semibold text-white hover:bg-spicy-paprika-500 transition">Buka Halaman Asal</a>
                    <button type="button" onclick="document.getElementById('modal-ai-preview').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAiPreview(title, meta, body, link) {
        document.getElementById('preview-title').textContent = title;
        document.getElementById('preview-meta').textContent = meta;
        document.getElementById('preview-body').textContent = body;
        document.getElementById('preview-link').href = link || '#';
        document.getElementById('modal-ai-preview').classList.remove('hidden');
    }
</script>
@endpush
