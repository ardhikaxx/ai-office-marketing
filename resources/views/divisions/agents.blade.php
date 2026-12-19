@extends('layouts.app')

@section('title', 'AI Agents — 7 Divisi')

@section('content')
    <x-page-header
        title="Tim AI Agent (7 Divisi)"
        subtitle="Pilih asisten AI yang Anda butuhkan — langsung klik Chat AI atau masuk ke ruang kerjanya."
    />

    @include('partials.tabs-agents')

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($agents as $agent)
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 flex flex-col justify-between gap-4 hover:border-blue-500/60 transition">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-extrabold text-white" style="background-color: {{ $agent->avatar_color }}">
                                {{ strtoupper(substr($agent->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-sm font-bold text-white">{{ $agent->name }}</h2>
                                    @if($agent->is_coordinator)
                                        <span class="rounded bg-blue-500/20 border border-blue-500/40 px-1.5 py-0.5 text-[10px] font-semibold text-blue-300">Project Lead</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-400">{{ $agent->division?->code }} • {{ $agent->division?->name }}</p>
                            </div>
                        </div>
                        <x-status-badge :status="$agent->status" />
                    </div>

                    <p class="mt-3 text-xs text-slate-300 leading-relaxed">{{ $agent->tagline }}</p>

                    <div class="mt-3 rounded-xl border border-[#1E2B48] bg-[#0D1426] px-3 py-2 text-[11px] text-blue-300 flex items-center gap-2">
                        <i data-lucide="activity" class="h-3.5 w-3.5 shrink-0"></i>
                        <span class="truncate">{{ $agent->current_activity ?: 'Siap membantu tugas divisi Anda.' }}</span>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach(array_slice($agent->quick_actions ?? [], 0, 2) as $qa)
                            <a href="{{ route('agents.chat', ['agentSlug' => $agent->slug, 'prompt' => $qa['prompt']]) }}" class="rounded-lg border border-[#243253] bg-[#18233D] px-2.5 py-1 text-[11px] text-slate-200 hover:border-blue-500 hover:text-white transition">
                                ✨ {{ $qa['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-[#1E2B48] space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] text-slate-400">
                        <span>{{ $agent->conversations_count }} percakapan • {{ $agent->ai_runs_count }} eksekusi</span>
                        <form method="POST" action="{{ route('agents.status', $agent) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-[#243253] bg-[#0D1426] px-2 py-1 text-[10px] text-slate-200">
                                <option value="available" @selected($agent->status === 'available')>Available</option>
                                <option value="working" @selected($agent->status === 'working')>Working</option>
                                <option value="waiting_approval" @selected($agent->status === 'waiting_approval')>Waiting Approval</option>
                                <option value="offline" @selected($agent->status === 'offline')>Offline</option>
                            </select>
                        </form>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('agents.chat', $agent->slug) }}" class="rounded-xl bg-blue-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-blue-500 transition">
                            Buka AI Chat
                        </a>
                        <a href="{{ route('divisions.show', $agent->division->slug) }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-2 text-center text-xs font-semibold text-slate-200 hover:text-white transition">
                            Ruang Divisi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
