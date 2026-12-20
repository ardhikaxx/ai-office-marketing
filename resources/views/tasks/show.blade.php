@extends('layouts.app')

@section('title', $task->code . ' — Detail Tugas')

@section('content')
    <x-page-header
        :title="$task->code . ' — ' . $task->title"
        :subtitle="($task->division?->short_name ?? '') . ' • Minggu ' . $task->target_week . ' • ' . $task->frequency"
    >
        @if($task->aiAgent)
            <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 transition">
                <i data-lucide="sparkles" class="h-4 w-4 text-pearl-beige-300"></i>
                Bantu AI ({{ $task->aiAgent->name }})
            </a>
        @endif
        <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2 text-xs font-semibold text-charcoal-brown-200 hover:border-spicy-paprika-500 hover:text-pearl-beige-50 transition">
            ← Kembali
        </a>
    </x-page-header>

    @include('partials.tabs-tasks')

    <!-- Highlighted AI Output Card -->
    @if(! empty($task->ai_draft_output))
        <div id="hasil-ai" class="mb-6 rounded-2xl border border-dark-khaki-500/50 bg-dark-khaki-900 p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <p class="text-[11px] font-medium text-pearl-beige-300">{{ $task->aiAgent?->name ?? 'AI Agent' }}</p>
                    <h2 class="mt-0.5 text-sm font-bold text-pearl-beige-50">Draf Hasil Tugas</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <button type="button" onclick="copyTextToClipboard(document.getElementById('highlighted-ai-output').innerText, 'Hasil AI berhasil disalin!')" class="inline-flex items-center gap-1.5 rounded-xl border border-charcoal-brown-700 bg-charcoal-brown-800/80 px-3 py-1.5 font-semibold text-pearl-beige-50 hover:border-spicy-paprika-500 cursor-pointer transition">
                        <i data-lucide="copy" class="h-3.5 w-3.5"></i> Salin
                    </button>
                    <form method="POST" action="{{ route('tasks.submit-approval', $task) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-pearl-beige-400/40 bg-pearl-beige-500/15 px-3 py-1.5 font-semibold text-pearl-beige-100 hover:bg-pearl-beige-700 hover:text-white cursor-pointer transition">
                            Ajukan Persetujuan
                        </button>
                    </form>
                    @if($task->status !== 'selesai')
                        <form method="POST" action="{{ route('tasks.status', $task) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="selesai">
                            <input type="hidden" name="note" value="Hasil kerja AI diperiksa dan tugas ditandai Selesai oleh pengguna.">
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 font-semibold text-white hover:bg-emerald-500 cursor-pointer transition">
                                Tandai Selesai
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div id="highlighted-ai-output" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-4 text-xs sm:text-sm text-charcoal-brown-100 whitespace-pre-line leading-relaxed max-h-96 overflow-y-auto">{{ $task->ai_draft_output }}</div>
        </div>
    @else
        <div class="mb-6 rounded-2xl border border-dashed border-dark-khaki-600/60 bg-dark-khaki-900/50 px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-grey-olive-300">Belum ada draf AI untuk tugas ini.</p>
            @if($task->aiAgent)
                <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="shrink-0 inline-flex items-center gap-2 rounded-xl border border-dark-khaki-500/40 bg-dark-khaki-700 px-4 py-2 text-xs font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 transition">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5 text-pearl-beige-300"></i>
                    Buat Draf dengan {{ $task->aiAgent->name }}
                </a>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Edit Form & AI Draft Output -->
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <x-status-badge :status="$task->status" />
                    <span class="text-xs text-grey-olive-400">PIC: <strong class="text-pearl-beige-50">{{ $task->pic_name }}</strong></span>
                </div>

                <div class="space-y-3 text-sm text-grey-olive-300 mb-6">
                    <div>
                        <p class="text-xs font-semibold text-grey-olive-400 mb-1">Deskripsi Tugas</p>
                        <p class="leading-relaxed">{{ $task->description ?: 'Belum ada deskripsi.' }}</p>
                    </div>
                    <div class="rounded-xl border border-spicy-paprika-500/30 bg-spicy-paprika-500/8 p-3.5">
                        <p class="text-xs font-semibold text-spicy-paprika-300 mb-1">Output yang Diharapkan</p>
                        <p class="text-xs text-charcoal-brown-200">{{ $task->expected_output ?: '-' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block font-semibold text-grey-olive-300 mb-1">Status</label>
                            <select name="status" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                                @foreach(\App\Models\Task::STATUSES as $k => $lbl)
                                    <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-grey-olive-300 mb-1">AI Agent</label>
                            <select name="ai_agent_id" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                                @foreach($divisionAgents as $da)
                                    <option value="{{ $da->id }}" @selected($task->ai_agent_id === $da->id)>{{ $da->name }} — {{ $da->role_title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-grey-olive-300 mb-1">Prioritas</label>
                            <select name="priority" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                                <option value="tinggi" @selected($task->priority === 'tinggi')>Tinggi</option>
                                <option value="sedang" @selected($task->priority === 'sedang')>Sedang</option>
                                <option value="rendah" @selected($task->priority === 'rendah')>Rendah</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-grey-olive-300 mb-1">Tenggat</label>
                            <input type="date" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Catatan Progres</label>
                        <textarea name="notes" rows="3" placeholder="Catatan progres atau kendala..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2.5 text-pearl-beige-50 placeholder-grey-olive-500">{{ old('notes', $task->notes) }}</textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Draf Hasil Kerja AI</label>
                        <textarea name="ai_draft_output" rows="6" placeholder="Edit atau tempel hasil kerja di sini..." class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3.5 py-2.5 text-pearl-beige-50 placeholder-grey-olive-500 font-mono text-[11px]">{{ old('ai_draft_output', $task->ai_draft_output) }}</textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-grey-olive-300 mb-1">Lampiran (maks. 5 MB)</label>
                        <input type="file" name="attachment" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-grey-olive-300">
                        @if($task->attachment_path)
                            <a href="{{ asset('storage/' . $task->attachment_path) }}" target="_blank" class="mt-1.5 inline-flex items-center gap-1.5 text-spicy-paprika-400 hover:underline">
                                <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> Lihat lampiran
                            </a>
                        @endif
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change History Sidebar -->
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h3 class="text-sm font-bold text-pearl-beige-50 mb-4 flex items-center gap-2">
                <i data-lucide="history" class="h-4 w-4 text-spicy-paprika-400"></i>
                Riwayat Perubahan
            </h3>
            <div class="space-y-3">
                @forelse($task->histories as $hist)
                    <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-3 text-xs">
                        <div class="flex items-center justify-between text-[11px] text-grey-olive-400 mb-1">
                            <span class="font-semibold text-pearl-beige-50">{{ $hist->user?->name ?? ($hist->aiAgent?->name ?? 'Sistem') }}</span>
                            <span>{{ $hist->created_at->diffForHumans() }}</span>
                        </div>
                        @if($hist->old_status || $hist->new_status)
                            <p class="text-[11px] text-spicy-paprika-300 mb-1">Status: {{ $hist->old_status ?? '-' }} → {{ $hist->new_status ?? '-' }}</p>
                        @endif
                        @if($hist->note)
                            <p class="text-[11px] text-grey-olive-300">{{ $hist->note }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-grey-olive-400">Belum ada riwayat perubahan pada tugas ini.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
