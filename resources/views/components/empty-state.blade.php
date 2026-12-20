@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda tambahkan akan tampil di sini.',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-dark-khaki-700/80 bg-charcoal-brown-900/70 px-6 py-12 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-charcoal-brown-800 text-dark-khaki-300">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </div>
    <h3 class="mt-4 text-sm font-semibold text-pearl-beige-50">{{ $title }}</h3>
    <p class="mx-auto mt-1.5 max-w-md text-xs text-grey-olive-400">{{ $description }}</p>
    @if($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
