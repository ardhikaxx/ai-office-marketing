@props([
    'title',
    'subtitle' => null,
    'simulation' => false,
])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between']) }}>
    <div>
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-pearl-beige-50">{{ $title }}</h1>
            @if($simulation)
                <span class="inline-flex items-center gap-1 rounded-full border border-pearl-beige-400/35 bg-pearl-beige-500/12 px-2.5 py-0.5 text-[11px] font-medium text-pearl-beige-200">
                    <i data-lucide="flask-conical" class="h-3 w-3"></i>
                    Data Simulasi — Dapat Diedit
                </span>
            @endif
        </div>
        @if($subtitle)
            <p class="mt-1 text-sm text-grey-olive-400">{{ $subtitle }}</p>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2.5">
            {{ $slot }}
        </div>
    @endif
</div>
