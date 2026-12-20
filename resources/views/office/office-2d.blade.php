@extends('layouts.app')

@section('title', 'Office 2D — Denah Ruangan')

@section('content')
    <x-page-header
        title="Denah Kantor 2D"
        subtitle="Peta 7 ruangan divisi dan progres tugas."
        :simulation="$activeProject->is_demo"
    />

    @include('partials.tabs-agents')

    <div class="rounded-3xl border border-charcoal-brown-800 bg-grey-olive-900 p-5 sm:p-6 space-y-5">
        <div class="flex items-center justify-between text-xs">
            <span class="font-semibold text-grey-olive-400">Sayap Utara</span>
            <span class="font-mono text-spicy-paprika-400">{{ $officePayload['project']['completed_tasks'] }}/{{ $officePayload['project']['total_tasks'] }} tugas ({{ $officePayload['project']['progress_percent'] }}%)</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach($officePayload['rooms'] as $index => $room)
                @if($index < 4)
                    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex flex-col justify-between gap-4 hover:border-spicy-paprika-500/50 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color: {{ $room['color_hex'] }}"></span>
                                <x-status-badge :status="$room['agent']['status'] ?? 'available'" />
                            </div>
                            <h3 class="mt-2.5 text-sm font-bold text-pearl-beige-50">{{ $room['room_label'] }}</h3>
                            <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-grey-olive-400">
                                @foreach($room['agents'] ?? [] as $rag)
                                    <a href="{{ $rag['chat_url'] }}" class="hover:text-spicy-paprika-300 transition">{{ $rag['name'] }}</a>@unless($loop->last)<span>•</span>@endunless
                                @endforeach
                            </div>
                            <div class="mt-3.5">
                                <div class="flex justify-between text-[11px] text-grey-olive-400 mb-1">
                                    <span>Tugas</span>
                                    <span class="font-mono text-pearl-beige-50">{{ $room['stats']['completed'] }}/{{ $room['stats']['total'] }}</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $room['stats']['percent'] }}%; background-color: {{ $room['color_hex'] }}"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-charcoal-brown-800/75">
                            <a href="{{ $room['agent']['chat_url'] ?? $room['division_url'] }}" class="rounded-xl bg-spicy-paprika-500/15 border border-spicy-paprika-500/35 px-3 py-1.5 text-center text-xs font-semibold text-spicy-paprika-200 hover:bg-spicy-paprika-600 hover:text-white transition">
                                Chat AI
                            </a>
                            <a href="{{ $room['division_url'] }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-center text-xs font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                                Ruang
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Central Hub Corridor -->
        <div class="rounded-2xl border border-dark-khaki-700/60 bg-dark-khaki-900 px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <i data-lucide="presentation" class="h-5 w-5 text-spicy-paprika-400 shrink-0"></i>
                <h2 class="text-sm font-bold text-pearl-beige-50">Ruang Rapat & Koordinasi Utama</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('approvals.index') }}" class="rounded-xl border border-pearl-beige-400/35 bg-pearl-beige-500/15 px-3 py-1.5 font-semibold text-pearl-beige-200 hover:bg-pearl-beige-500/25 transition">
                    Persetujuan ({{ $pendingApprovalsCount ?? 0 }})
                </a>
                <a href="{{ route('timeline.index') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:border-spicy-paprika-500 transition">
                    Timeline
                </a>
                <a href="{{ route('tasks.board') }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-1.5 font-medium text-charcoal-brown-200 hover:border-spicy-paprika-500 transition">
                    Kanban
                </a>
            </div>
        </div>

        <div class="text-xs font-semibold text-grey-olive-400">Sayap Selatan</div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($officePayload['rooms'] as $index => $room)
                @if($index >= 4)
                    <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-4 flex flex-col justify-between gap-4 hover:border-spicy-paprika-500/50 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color: {{ $room['color_hex'] }}"></span>
                                <x-status-badge :status="$room['agent']['status'] ?? 'available'" />
                            </div>
                            <h3 class="mt-2.5 text-sm font-bold text-pearl-beige-50">{{ $room['room_label'] }}</h3>
                            <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-grey-olive-400">
                                @foreach($room['agents'] ?? [] as $rag)
                                    <a href="{{ $rag['chat_url'] }}" class="hover:text-spicy-paprika-300 transition">{{ $rag['name'] }}</a>@unless($loop->last)<span>•</span>@endunless
                                @endforeach
                            </div>
                            <div class="mt-3.5">
                                <div class="flex justify-between text-[11px] text-grey-olive-400 mb-1">
                                    <span>Tugas</span>
                                    <span class="font-mono text-pearl-beige-50">{{ $room['stats']['completed'] }}/{{ $room['stats']['total'] }}</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-charcoal-brown-800 overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $room['stats']['percent'] }}%; background-color: {{ $room['color_hex'] }}"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-charcoal-brown-800/75">
                            <a href="{{ $room['agent']['chat_url'] ?? $room['division_url'] }}" class="rounded-xl bg-spicy-paprika-500/15 border border-spicy-paprika-500/35 px-3 py-1.5 text-center text-xs font-semibold text-spicy-paprika-200 hover:bg-spicy-paprika-600 hover:text-white transition">
                                Chat AI
                            </a>
                            <a href="{{ $room['division_url'] }}" class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-800/75 px-3 py-1.5 text-center text-xs font-medium text-charcoal-brown-200 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50 transition">
                                Ruang
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
