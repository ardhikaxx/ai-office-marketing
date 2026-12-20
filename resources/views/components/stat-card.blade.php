@props([
    'label',
    'value',
    'subtext' => null,
    'icon' => 'activity',
    'accent' => 'blue',
])

@php
    $accentStyles = match ($accent) {
        'emerald' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
        'violet' => 'bg-dark-khaki-500/15 text-dark-khaki-300 border-dark-khaki-400/35',
        'amber' => 'bg-pearl-beige-500/15 text-pearl-beige-300 border-pearl-beige-400/35',
        'rose' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
        'cyan' => 'bg-pearl-beige-600/20 text-pearl-beige-200 border-pearl-beige-500/35',
        default => 'bg-spicy-paprika-500/15 text-spicy-paprika-400 border-spicy-paprika-500/30',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl bg-charcoal-brown-900 border border-charcoal-brown-800 p-5 flex items-start justify-between gap-4']) }}>
    <div class="min-w-0">
        <p class="text-xs font-medium text-grey-olive-400">{{ $label }}</p>
        <p class="mt-2 text-2xl font-bold tracking-tight text-pearl-beige-50 font-mono">{{ $value }}</p>
        @if($subtext)
            <p class="mt-1.5 text-xs text-grey-olive-400">{{ $subtext }}</p>
        @endif
    </div>
    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $accentStyles }}">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </div>
</div>
