@props(['items' => []])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-center gap-1.5 rounded-2xl border border-charcoal-brown-800 bg-grey-olive-900 p-1.5']) }}>
    @foreach($items as $item)
        @php $active = $item['active'] ?? false; @endphp
        <a href="{{ $item['url'] }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ $active ? 'bg-spicy-paprika-600 text-white' : 'text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50' }}">
            @if(! empty($item['icon']))
                <i data-lucide="{{ $item['icon'] }}" class="h-3.5 w-3.5"></i>
            @endif
            <span>{{ $item['label'] }}</span>
            @if(isset($item['badge']) && $item['badge'] > 0)
                <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $active ? 'bg-white/20 text-white' : 'bg-pearl-beige-500/20 text-pearl-beige-200' }}">{{ $item['badge'] }}</span>
            @endif
        </a>
    @endforeach
</div>
