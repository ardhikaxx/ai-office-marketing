@props([
    'label',
    'value',
    'subtext' => null,
    'icon' => 'activity',
    'accent' => 'blue',
])

@php
    $accentStyles = match ($accent) {
        'emerald' => 'bg-emerald-500/12 text-emerald-400',
        'violet' => 'bg-dark-khaki-500/15 text-dark-khaki-300',
        'amber' => 'bg-pearl-beige-500/12 text-pearl-beige-300',
        'rose' => 'bg-rose-500/12 text-rose-400',
        'cyan' => 'bg-pearl-beige-600/15 text-pearl-beige-200',
        default => 'bg-spicy-paprika-500/12 text-spicy-paprika-400',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl bg-charcoal-brown-900 border border-charcoal-brown-800 p-4 sm:p-5 flex items-start justify-between gap-3']) }}>
    <div class="min-w-0">
        <p class="text-xs font-medium text-grey-olive-400">{{ $label }}</p>
        <p class="mt-1.5 text-xl sm:text-2xl font-bold tracking-tight text-pearl-beige-50 font-mono">{{ $value }}</p>
        @if($subtext)
            <p class="mt-1 text-[11px] text-grey-olive-400 truncate">{{ $subtext }}</p>
        @endif
    </div>
    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $accentStyles }}">
        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
    </div>
</div>
