@extends('layouts.app')

@section('title', 'Timeline 12 Minggu')

@section('content')
    <x-page-header
        title="Project Timeline — Roadmap 12 Minggu (3 Bulan)"
        subtitle="Klik salah satu dari 12 minggu di bawah ini untuk memeriksa fokus divisi, daftar tugas, status pekerjaan, tenggat waktu, dan hasil yang diharapkan."
    />

    @include('partials.tabs-tasks')

    <!-- 12-Week Clickable Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3 mb-6">
        @foreach($weeks as $w)
            @php $isSelected = $w['week'] === $selectedWeek; @endphp
            <a href="{{ route('timeline.index', ['week' => $w['week']]) }}" class="rounded-2xl border p-3.5 transition block {{ $isSelected ? 'border-blue-500 bg-blue-600/15' : 'border-[#243253] bg-[#11182C] hover:border-blue-500/60' }}">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs font-bold {{ $isSelected ? 'text-blue-300' : 'text-white' }}">Minggu {{ $w['week'] }}</span>
                    <span class="font-mono text-[11px] font-semibold text-emerald-400">{{ $w['percent'] }}%</span>
                </div>
                <p class="mt-1 text-[11px] font-semibold text-slate-200 line-clamp-2 min-h-[30px]">{{ $w['phase'] }}</p>
                <div class="mt-2.5 h-1.5 w-full rounded-full bg-[#18233D] overflow-hidden">
                    <div class="h-full rounded-full bg-blue-500" style="width: {{ $w['percent'] }}%"></div>
                </div>
                <p class="mt-1.5 text-[10px] text-slate-400">{{ $w['completed_tasks'] }}/{{ $w['total_tasks'] }} tugas selesai</p>
            </a>
        @endforeach
    </div>

    <!-- Active Selected Week Detail -->
    @if($activeWeekData)
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="rounded-full bg-blue-600/20 border border-blue-500/40 px-3 py-0.5 font-mono text-xs font-bold text-blue-300">Minggu ke-{{ $activeWeekData['week'] }}</span>
                            <span class="text-xs font-semibold text-violet-300">{{ $activeWeekData['phase'] }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-white">{{ $activeWeekData['title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-400 max-w-3xl">{{ $activeWeekData['summary'] }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @foreach($activeWeekData['divisions'] as $div)
                            <a href="{{ route('divisions.show', $div->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-[#243253] bg-[#11182C] px-3 py-1.5 text-xs font-semibold text-white hover:border-blue-500">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $div->color_hex }}"></span>
                                {{ $div->code }} • {{ $div->short_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="divide-y divide-[#1E2B48]">
                @forelse($activeWeekData['tasks'] as $task)
                    <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-[#18233D]/40 transition">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('tasks.show', $task) }}" class="font-mono text-xs font-bold text-blue-400 hover:underline">{{ $task->code }}</a>
                                <span class="inline-flex items-center gap-1 text-[11px] text-slate-300">
                                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->division?->color_hex }}"></span>
                                    {{ $task->division?->short_name }}
                                </span>
                                <x-status-badge :status="$task->status" />
                                @if($task->due_date)
                                    <span class="text-[11px] text-slate-400">Tenggat: {{ $task->due_date->format('d M Y') }}</span>
                                @endif
                            </div>
                            <a href="{{ route('tasks.show', $task) }}" class="mt-1 block text-sm font-semibold text-white hover:text-blue-300">{{ $task->title }}</a>
                            <p class="mt-0.5 text-xs text-slate-400"><strong class="text-slate-300">Output diharapkan:</strong> {{ $task->expected_output }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if($task->aiAgent)
                                <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-violet-500/40 bg-violet-600/15 px-3 py-1.5 text-xs font-semibold text-violet-200 hover:bg-violet-600 hover:text-white transition">
                                    <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                                    Bantu AI
                                </a>
                            @endif
                            <a href="{{ route('tasks.show', $task) }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-1.5 text-xs font-medium text-slate-200 hover:text-white">
                                Kelola
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6">
                        <x-empty-state icon="calendar" title="Belum ada tugas dijadwalkan di minggu ini" description="Anda dapat menambahkan tugas baru dari menu My Tasks." />
                    </div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
