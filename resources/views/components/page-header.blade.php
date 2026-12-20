@props([
    'title',
    'subtitle' => null,
    'simulation' => false,
])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between']) }}>
    <div class="min-w-0">
        <div class="flex flex-wrap items-baseline gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-pearl-beige-50">{{ $title }}</h1>
            @if($simulation)
                <span class="text-xs font-medium text-grey-olive-400">• Mode Demo</span>
            @endif
        </div>
        @if($subtitle)
            <p class="mt-1 text-xs sm:text-sm text-grey-olive-400">{{ $subtitle }}</p>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
