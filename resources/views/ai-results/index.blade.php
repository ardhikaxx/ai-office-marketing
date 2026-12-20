@extends('layouts.app')

@section('title', 'Hasil Kerja AI')

@section('content')
    <x-page-header
        title="Hasil Kerja AI"
        subtitle="Semua hasil tugas dan draf yang dikerjakan oleh 7 AI Agent terkumpul rapi di sini. Anda bisa langsung membaca, menyalin, mengedit, atau menandai tugas selesai."
    >
        <a href="{{ route('agents.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">
            <i data-lucide="bot" class="h-4 w-4"></i>
            Minta Bantuan AI Lagi
        </a>
    </x-page-header>

    @include('partials.tabs-tasks')

    <!-- Simple Filter by AI Agent -->
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('ai-results.index') }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ ! $agentFilter ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">
            Semua AI Agent
        </a>
        @foreach($agents as $ag)
            <a href="{{ route('ai-results.index', ['agent_id' => $ag->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 font-semibold transition {{ $agentFilter === $ag->id ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">
                <span class="h-2 w-2 rounded-full" style="background-color: {{ $ag->avatar_color }}"></span>
                {{ $ag->name }}
            </a>
        @endforeach
    </div>

    <!-- Section 1: Hasil Tugas dari AI -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-sm font-bold text-pearl-beige-50 flex items-center gap-2">
                    <i data-lucide="sparkles" class="h-4 w-4 text-dark-khaki-300"></i>
                    Hasil Tugas yang Dikerjakan AI ({{ $tasksWithAi->count() }} Tugas)
                </h2>
                <p class="text-xs text-grey-olive-400">Otomatis terisi setiap kali Anda mengklik "Bantu Saya dengan AI" pada tugas di daftar tugas.</p>
            </div>
        </div>

        @if($tasksWithAi->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($tasksWithAi as $task)
                    <div class="rounded-2xl border border-dark-khaki-600/50 bg-charcoal-brown-900 p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-lg bg-dark-khaki-500/15 border border-dark-khaki-400/35 px-2 py-0.5 text-[11px] font-bold text-dark-khaki-200">
                                        ✨ Hasil dari {{ $task->aiAgent?->name ?? 'AI Agent' }}
                                    </span>
                                    <span class="font-mono text-xs font-bold text-spicy-paprika-400">{{ $task->code }}</span>
                                </div>
                                <x-status-badge :status="$task->status" />
                            </div>

                            <a href="{{ route('tasks.show', $task) }}" class="text-sm font-bold text-pearl-beige-50 hover:text-spicy-paprika-300 block">
                                {{ $task->title }}
                            </a>
                            <p class="mt-0.5 text-[11px] text-grey-olive-400">{{ $task->division?->short_name }} • Diperbarui {{ $task->updated_at->diffForHumans() }}</p>

                            <div id="task-ai-output-{{ $task->id }}" class="mt-3 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3.5 text-xs text-charcoal-brown-200 whitespace-pre-line line-clamp-5 leading-relaxed">{{ $task->ai_draft_output }}</div>
                        </div>

                        <div class="pt-3 border-t border-charcoal-brown-800/75 flex flex-wrap items-center gap-2 text-xs">
                            <button type="button" onclick="openAiPreview(@js($task->code . ' — ' . $task->title), @js('Dibuat oleh ' . ($task->aiAgent?->name ?? 'AI Agent')), document.getElementById('task-ai-output-{{ $task->id }}').innerText, @js(route('tasks.show', $task)))" class="rounded-xl bg-spicy-paprika-600 px-3 py-1.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
                                Baca Lengkap
                            </button>
                            <button type="button" onclick="copyTextToClipboard(document.getElementById('task-ai-output-{{ $task->id }}').innerText, 'Hasil AI berhasil disalin!')" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">
                                Salin
                            </button>
                            <a href="{{ route('tasks.show', $task) }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                                Edit Tugas
                            </a>
                            @if($task->status !== 'selesai')
                                <form method="POST" action="{{ route('tasks.status', $task) }}" class="ml-auto">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-3 py-1.5 font-semibold text-emerald-300 hover:bg-emerald-600 hover:text-white cursor-pointer transition">
                                        ✓ Tandai Selesai
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="sparkles" title="Belum ada hasil tugas dari AI" description="Buka tab Daftar Tugas (93), lalu klik tombol 'Bantu Saya dengan AI' pada tugas mana saja — hasilnya otomatis tersimpan di sini.">
                <a href="{{ route('tasks.index') }}" class="inline-block rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 transition">Pilih Tugas untuk Dibantu AI</a>
            </x-empty-state>
        @endif
    </div>

    <!-- Section 2: Riwayat Semua Output Generator & Chat AI -->
    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
        <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-4">
            <h2 class="text-sm font-bold text-pearl-beige-50">Riwayat Pekerjaan AI Lainnya (Caption, Promo, Visual Brief, Analisis & Chat)</h2>
            <p class="text-xs text-grey-olive-400">Setiap jawaban AI dari Content Studio, Ruang Divisi, KPI Analytics, maupun Chat tersimpan otomatis di sini.</p>
        </div>

        <div class="divide-y divide-charcoal-brown-800/75">
            @forelse($aiRuns as $run)
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 hover:bg-charcoal-brown-800/40">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-charcoal-brown-800 px-2.5 py-0.5 text-[11px] font-semibold text-pearl-beige-50">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $run->aiAgent?->avatar_color ?? '#E0561F' }}"></span>
                                {{ $run->aiAgent?->name ?? 'AI Agent' }}
                            </span>
                            <span class="rounded bg-spicy-paprika-500/15 px-2 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">{{ strtoupper(str_replace('_', ' ', $run->action_type)) }}</span>
                            @if($run->task)
                                <a href="{{ route('tasks.show', $run->task) }}" class="font-mono text-[11px] font-bold text-pearl-beige-300 hover:underline">{{ $run->task->code }}</a>
                            @endif
                            <span class="text-[11px] text-grey-olive-500">{{ $run->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs font-semibold text-pearl-beige-50">{{ $run->prompt_summary }}</p>
                        <p id="run-text-{{ $run->id }}" class="mt-1.5 text-xs text-grey-olive-400 line-clamp-2 whitespace-pre-line">{{ $run->response_text }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 text-xs">
                        <button type="button" onclick="openAiPreview(@js($run->prompt_summary), @js('Hasil dari ' . ($run->aiAgent?->name ?? 'AI Agent') . ' • ' . $run->created_at->format('d M Y H:i')), document.getElementById('run-text-{{ $run->id }}').innerText, @js($run->task ? route('tasks.show', $run->task) : ($run->conversation ? route('chat.show', $run->conversation) : route('agents.index'))))" class="rounded-xl border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-3 py-1.5 font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">
                            Lihat Hasil
                        </button>
                        <button type="button" onclick="copyTextToClipboard(document.getElementById('run-text-{{ $run->id }}').innerText, 'Hasil AI disalin!')" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 cursor-pointer transition">
                            Salin
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-grey-olive-400">Belum ada riwayat pekerjaan AI lainnya.</div>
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
