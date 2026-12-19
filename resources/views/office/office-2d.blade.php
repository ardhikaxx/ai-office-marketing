@extends('layouts.app')

@section('title', 'Office 2D — Denah Ruangan')

@section('content')
    <x-page-header
        title="Denah Kantor 2D"
        subtitle="Tampilan peta ruangan sederhana untuk semua perangkat."
        :simulation="$activeProject->is_demo"
    />

    @include('partials.tabs-agents')

    <!-- 2D Architectural Floorplan -->
    <div class="rounded-3xl border border-[#243253] bg-[#0D1426] p-5 sm:p-7">
        <!-- North Wing (4 Divisions) -->
        <div class="mb-3 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400">Sayap Utara — Strategi, Konten, Visual & Komunitas</span>
            <span class="font-mono text-xs text-blue-400">Progres Keseluruhan: {{ $officePayload['project']['completed_tasks'] }}/{{ $officePayload['project']['total_tasks'] }} ({{ $officePayload['project']['progress_percent'] }}%)</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach($officePayload['rooms'] as $index => $room)
                @if($index < 4)
                    <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-4 flex flex-col justify-between gap-4 hover:border-blue-500/60 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold" style="color: {{ $room['color_hex'] }}">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $room['color_hex'] }}"></span>
                                    {{ $room['code'] }}
                                </span>
                                <x-status-badge :status="$room['agent']['status'] ?? 'available'" />
                            </div>
                            <h3 class="mt-2 text-sm font-bold text-white">{{ $room['room_label'] }}</h3>
                            <div class="mt-1.5 flex flex-wrap gap-1">
                                @foreach($room['agents'] ?? [] as $rag)
                                    <a href="{{ $rag['chat_url'] }}" class="inline-flex items-center gap-1 rounded-md border border-[#243253] bg-[#0D1426] px-2 py-0.5 text-[10px] font-semibold text-blue-300 hover:border-blue-500 hover:text-white">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $rag['avatar_color'] }}"></span>
                                        {{ $rag['name'] }}
                                    </a>
                                @endforeach
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-400 line-clamp-2">{{ $room['agent']['current_activity'] ?? $room['description'] }}</p>
                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                                    <span>Tugas Divisi</span>
                                    <span class="font-mono text-white">{{ $room['stats']['completed'] }}/{{ $room['stats']['total'] }} ({{ $room['stats']['percent'] }}%)</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-[#18233D] overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $room['stats']['percent'] }}%; background-color: {{ $room['color_hex'] }}"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-[#1E2B48]">
                            <a href="{{ $room['agent']['chat_url'] ?? $room['division_url'] }}" class="rounded-xl bg-blue-600/20 border border-blue-500/35 px-3 py-2 text-center text-xs font-semibold text-blue-200 hover:bg-blue-600 hover:text-white transition">
                                AI Chat
                            </a>
                            <a href="{{ $room['division_url'] }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-2 text-center text-xs font-semibold text-slate-200 hover:text-white transition">
                                Masuk Ruang
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Central Hub Corridor -->
        <div class="my-5 rounded-2xl border border-blue-500/30 bg-[#14203C]/70 px-5 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600/20 border border-blue-500/40 text-blue-300">
                    <i data-lucide="presentation" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-white">Area Kerja Bersama & Ruang Rapat Utama</h2>
                    <p class="text-xs text-slate-400">Pusat koordinasi lintas divisi, papan progres 93 tugas, jadwal 12 minggu, dan persetujuan pemilik usaha.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('approvals.index') }}" class="rounded-xl border border-amber-500/40 bg-amber-500/15 px-3 py-2 text-xs font-semibold text-amber-200 hover:bg-amber-500/25">
                    Approval Center ({{ $pendingApprovalsCount ?? 0 }})
                </a>
                <a href="{{ route('timeline.index') }}" class="rounded-xl border border-[#243253] bg-[#11182C] px-3 py-2 text-xs font-semibold text-slate-200 hover:border-blue-500">
                    Timeline 12 Minggu
                </a>
                <a href="{{ route('tasks.board') }}" class="rounded-xl border border-[#243253] bg-[#11182C] px-3 py-2 text-xs font-semibold text-slate-200 hover:border-blue-500">
                    Task Board
                </a>
            </div>
        </div>

        <!-- South Wing (3 Divisions) -->
        <div class="mb-3">
            <span class="text-xs font-semibold text-slate-400">Sayap Selatan — Iklan & Analitik, Promosi & Kemitraan, Website & SEO</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($officePayload['rooms'] as $index => $room)
                @if($index >= 4)
                    <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-4 flex flex-col justify-between gap-4 hover:border-blue-500/60 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold" style="color: {{ $room['color_hex'] }}">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $room['color_hex'] }}"></span>
                                    {{ $room['code'] }}
                                </span>
                                <x-status-badge :status="$room['agent']['status'] ?? 'available'" />
                            </div>
                            <h3 class="mt-2 text-sm font-bold text-white">{{ $room['room_label'] }}</h3>
                            <div class="mt-1.5 flex flex-wrap gap-1">
                                @foreach($room['agents'] ?? [] as $rag)
                                    <a href="{{ $rag['chat_url'] }}" class="inline-flex items-center gap-1 rounded-md border border-[#243253] bg-[#0D1426] px-2 py-0.5 text-[10px] font-semibold text-blue-300 hover:border-blue-500 hover:text-white">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $rag['avatar_color'] }}"></span>
                                        {{ $rag['name'] }}
                                    </a>
                                @endforeach
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-400 line-clamp-2">{{ $room['agent']['current_activity'] ?? $room['description'] }}</p>
                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                                    <span>Tugas Divisi</span>
                                    <span class="font-mono text-white">{{ $room['stats']['completed'] }}/{{ $room['stats']['total'] }} ({{ $room['stats']['percent'] }}%)</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-[#18233D] overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $room['stats']['percent'] }}%; background-color: {{ $room['color_hex'] }}"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-[#1E2B48]">
                            <a href="{{ $room['agent']['chat_url'] ?? $room['division_url'] }}" class="rounded-xl bg-blue-600/20 border border-blue-500/35 px-3 py-2 text-center text-xs font-semibold text-blue-200 hover:bg-blue-600 hover:text-white transition">
                                AI Chat
                            </a>
                            <a href="{{ $room['division_url'] }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-2 text-center text-xs font-semibold text-slate-200 hover:text-white transition">
                                Masuk Ruang
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
