@props([
    'label',
    'value',
    'subtext' => null,
    'icon' => 'activity',
    'accent' => 'blue',
])

@php
    $accentStyles = match ($accent) {
        'emerald' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/25',
        'violet' => 'bg-violet-500/15 text-violet-400 border-violet-500/25',
        'amber' => 'bg-amber-500/15 text-amber-400 border-amber-500/25',
        'rose' => 'bg-rose-500/15 text-rose-400 border-rose-500/25',
        'cyan' => 'bg-cyan-500/15 text-cyan-400 border-cyan-500/25',
        default => 'bg-blue-500/15 text-blue-400 border-blue-500/25',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl bg-[#11182C] border border-[#243253] p-5 flex items-start justify-between gap-4']) }}>
    <div class="min-w-0">
        <p class="text-xs font-medium text-slate-400">{{ $label }}</p>
        <p class="mt-2 text-2xl font-bold tracking-tight text-white font-mono">{{ $value }}</p>
        @if($subtext)
            <p class="mt-1.5 text-xs text-slate-400">{{ $subtext }}</p>
        @endif
    </div>
    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $accentStyles }}">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </div>
</div>
