@extends('layouts.app')

@section('title', 'Task Board Kanban')

@section('content')
    <x-page-header
        title="Task Board — Papan Kanban"
        subtitle="Seret kartu tugas antar kolom atau ubah status langsung. Status Selesai hanya bisa ditetapkan secara manual oleh Anda."
    />

    @include('partials.tabs-tasks')

    <form method="GET" action="{{ route('tasks.board') }}" class="mb-5 flex flex-wrap items-center gap-3 rounded-2xl border border-[#243253] bg-[#11182C] p-3.5">
        <select name="division" onchange="this.form.submit()" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-xs text-white">
            <option value="">Semua 7 Divisi</option>
            @foreach($divisions as $d)
                <option value="{{ $d->id }}" @selected(request('division') == $d->id)>{{ $d->code }} — {{ $d->short_name }}</option>
            @endforeach
        </select>
        <select name="week" onchange="this.form.submit()" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-xs text-white">
            <option value="">Semua Minggu (1–12)</option>
            @for($w = 1; $w <= 12; $w++)
                <option value="{{ $w }}" @selected(request('week') == $w)>Minggu ke-{{ $w }}</option>
            @endfor
        </select>
        <a href="{{ route('tasks.board') }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-2 text-xs text-slate-300 hover:text-white">Reset</a>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($columns as $statusKey => $col)
            <div class="kanban-column flex flex-col rounded-2xl border {{ $col['color'] }} bg-[#0D1426] min-h-[65vh]" data-status="{{ $statusKey }}" ondragover="event.preventDefault()" ondrop="handleKanbanDrop(event, '{{ $statusKey }}')">
                <div class="flex items-center justify-between border-b border-[#243253] px-4 py-3">
                    <span class="text-xs font-bold text-white">{{ $col['label'] }}</span>
                    <span class="kanban-count rounded-full bg-[#18233D] px-2.5 py-0.5 font-mono text-[11px] font-semibold text-slate-200">{{ $col['items']->count() }}</span>
                </div>
                <div class="flex-1 space-y-2.5 overflow-y-auto p-3 max-h-[70vh]">
                    @foreach($col['items'] as $task)
                        <div draggable="true" ondragstart="event.dataTransfer.setData('text/plain', '{{ $task->id }}')" id="kanban-card-{{ $task->id }}" data-task-id="{{ $task->id }}" class="rounded-xl border border-[#243253] bg-[#11182C] p-3.5 hover:border-blue-500/60 transition cursor-grab active:cursor-grabbing">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] font-bold text-blue-400">{{ $task->code }} • M{{ $task->target_week }}</span>
                                <span class="inline-flex items-center gap-1 text-[10px] text-slate-400">
                                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->division?->color_hex }}"></span>
                                    {{ $task->division?->short_name }}
                                </span>
                            </div>
                            <a href="{{ route('tasks.show', $task) }}" class="mt-1.5 block text-xs font-semibold text-white hover:text-blue-300 leading-snug">
                                {{ $task->title }}
                            </a>
                            @if(! empty($task->ai_draft_output))
                                <a href="{{ route('tasks.show', $task) }}#hasil-ai" class="mt-2 inline-flex items-center gap-1 rounded-full border border-violet-500/40 bg-violet-500/15 px-2 py-0.5 text-[10px] font-bold text-violet-300 hover:bg-violet-600 hover:text-white">
                                    ✨ Lihat Hasil AI
                                </a>
                            @endif
                            <div class="mt-3 flex items-center justify-between gap-2 pt-2 border-t border-[#1E2B48]">
                                @if($task->aiAgent)
                                    <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1 text-[10px] font-semibold text-violet-300 hover:text-violet-200">
                                        <i data-lucide="sparkles" class="h-3 w-3"></i>
                                        Bantu AI
                                    </a>
                                @endif
                                <a href="{{ route('tasks.show', $task) }}" class="text-[10px] text-slate-400 hover:text-white">Detail →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
    async function handleKanbanDrop(event, newStatus) {
        event.preventDefault();
        const taskId = event.dataTransfer.getData('text/plain');
        const card = document.getElementById('kanban-card-' + taskId);
        if (!card) return;

        const targetCol = event.currentTarget.querySelector('.space-y-2\\.5');
        targetCol.prepend(card);

        try {
            const res = await fetch(`/tasks/${taskId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ status: newStatus }),
            });
            if (res.ok) {
                const data = await res.json();
                window.AomToast.fire({ icon: 'success', title: `Status diubah ke ${data.status_label}` });
                document.querySelectorAll('.kanban-column').forEach(col => {
                    const count = col.querySelectorAll('[data-task-id]').length;
                    col.querySelector('.kanban-count').textContent = count;
                });
            }
        } catch (e) {
            window.AomToast.fire({ icon: 'error', title: 'Gagal memperbarui status tugas.' });
        }
    }
</script>
@endpush
