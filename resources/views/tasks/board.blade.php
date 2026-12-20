@extends('layouts.app')

@section('title', 'Task Board Kanban')

@section('content')
    <x-page-header
        title="Task Board — Papan Kanban"
        subtitle="Seret kartu tugas antar kolom atau ubah status langsung. Status Selesai hanya bisa ditetapkan secara manual oleh Anda."
    />

    @include('partials.tabs-tasks')

    <form method="GET" action="{{ route('tasks.board') }}" class="mb-5 flex flex-wrap items-center gap-3 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3.5">
        <select name="division" onchange="this.form.submit()" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50">
            <option value="">Semua 7 Divisi</option>
            @foreach($divisions as $d)
                <option value="{{ $d->id }}" @selected(request('division') == $d->id)>{{ $d->code }} — {{ $d->short_name }}</option>
            @endforeach
        </select>
        <select name="week" onchange="this.form.submit()" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs text-pearl-beige-50">
            <option value="">Semua Minggu (1–12)</option>
            @for($w = 1; $w <= 12; $w++)
                <option value="{{ $w }}" @selected(request('week') == $w)>Minggu ke-{{ $w }}</option>
            @endfor
        </select>
        <a href="{{ route('tasks.board') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">Reset</a>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($columns as $statusKey => $col)
            <div class="kanban-column flex flex-col rounded-2xl border {{ $col['color'] }} bg-grey-olive-900 min-h-[65vh]" data-status="{{ $statusKey }}" ondragover="event.preventDefault()" ondrop="handleKanbanDrop(event, '{{ $statusKey }}')">
                <div class="flex items-center justify-between border-b border-charcoal-brown-800 px-4 py-3">
                    <span class="text-xs font-bold text-pearl-beige-50">{{ $col['label'] }}</span>
                    <span class="kanban-count rounded-full bg-charcoal-brown-800 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-charcoal-brown-200">{{ $col['items']->count() }}</span>
                </div>
                <div class="flex-1 space-y-2.5 overflow-y-auto p-3 max-h-[70vh]">
                    @foreach($col['items'] as $task)
                        <div draggable="true" ondragstart="event.dataTransfer.setData('text/plain', '{{ $task->id }}')" id="kanban-card-{{ $task->id }}" data-task-id="{{ $task->id }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3.5 hover:border-spicy-paprika-500/60 transition cursor-grab active:cursor-grabbing">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] font-bold text-spicy-paprika-400">{{ $task->code }} • M{{ $task->target_week }}</span>
                                <span class="inline-flex items-center gap-1 text-[10px] text-grey-olive-400">
                                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->division?->color_hex }}"></span>
                                    {{ $task->division?->short_name }}
                                </span>
                            </div>
                            <a href="{{ route('tasks.show', $task) }}" class="mt-1.5 block text-xs font-semibold text-pearl-beige-50 hover:text-spicy-paprika-300 leading-snug">
                                {{ $task->title }}
                            </a>
                            @if(! empty($task->ai_draft_output))
                                <a href="{{ route('tasks.show', $task) }}#hasil-ai" class="mt-2 inline-flex items-center gap-1 rounded-full border border-dark-khaki-400/40 bg-dark-khaki-500/15 px-2 py-0.5 text-[10px] font-bold text-pearl-beige-200 hover:bg-dark-khaki-700 hover:text-white transition">
                                    ✨ Lihat Hasil AI
                                </a>
                            @endif
                            <div class="mt-3 flex items-center justify-between gap-2 pt-2 border-t border-charcoal-brown-800/75">
                                @if($task->aiAgent)
                                    <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1 text-[10px] font-semibold text-pearl-beige-300 hover:text-pearl-beige-100">
                                        <i data-lucide="sparkles" class="h-3 w-3"></i>
                                        Bantu AI
                                    </a>
                                @endif
                                <a href="{{ route('tasks.show', $task) }}" class="text-[10px] text-grey-olive-400 hover:text-pearl-beige-50">Detail →</a>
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
