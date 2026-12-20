@props(['compact' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-charcoal-brown-900 border border-dark-khaki-700/80 text-spicy-paprika-400">
        <svg viewBox="0 0 40 40" fill="none" class="h-7 w-7" aria-hidden="true">
            <!-- Office Building Structure -->
            <rect x="7" y="12" width="15" height="21" rx="2" stroke="#e0561f" stroke-width="2" fill="#131311"/>
            <rect x="22" y="18" width="11" height="15" rx="1.5" stroke="#998c66" stroke-width="2" fill="#1c1b17"/>
            <!-- Office Windows -->
            <rect x="11" y="16" width="2.5" height="2.5" rx="0.5" fill="#f3bba5"/>
            <rect x="15.5" y="16" width="2.5" height="2.5" rx="0.5" fill="#f3bba5"/>
            <rect x="11" y="21" width="2.5" height="2.5" rx="0.5" fill="#ed9978"/>
            <rect x="15.5" y="21" width="2.5" height="2.5" rx="0.5" fill="#ed9978"/>
            <rect x="11" y="26" width="2.5" height="2.5" rx="0.5" fill="#e0561f"/>
            <rect x="15.5" y="26" width="2.5" height="2.5" rx="0.5" fill="#e0561f"/>
            <rect x="25.5" y="22" width="3.5" height="2.5" rx="0.5" fill="#dcdcbc"/>
            <rect x="25.5" y="27" width="3.5" height="2.5" rx="0.5" fill="#b9b979"/>
            <!-- AI Circuit Node / Spark Above Building -->
            <path d="M27.5 6L28.8 9.2L32 10.5L28.8 11.8L27.5 15L26.2 11.8L23 10.5L26.2 9.2L27.5 6Z" fill="#e7774b"/>
            <circle cx="14.5" cy="8.5" r="2" fill="#caca9b"/>
            <path d="M16.5 8.5H23" stroke="#ada385" stroke-width="1.5" stroke-dasharray="2 2"/>
        </svg>
    </div>
    @unless($compact)
        <div class="flex flex-col leading-tight">
            <span class="text-sm font-extrabold tracking-tight text-pearl-beige-50">AI OFFICE <span class="text-spicy-paprika-400">MARKETING</span></span>
            <span class="text-[11px] font-medium text-grey-olive-400">Your AI-Powered Digital Marketing Office</span>
        </div>
    @endunless
</div>
