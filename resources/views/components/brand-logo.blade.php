@props(['compact' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#18233D] border border-[#2E4270] text-blue-400">
        <svg viewBox="0 0 40 40" fill="none" class="h-7 w-7" aria-hidden="true">
            <!-- Office Building Structure -->
            <rect x="7" y="12" width="15" height="21" rx="2" stroke="#3B82F6" stroke-width="2" fill="#0F172A"/>
            <rect x="22" y="18" width="11" height="15" rx="1.5" stroke="#7C3AED" stroke-width="2" fill="#11182C"/>
            <!-- Office Windows -->
            <rect x="11" y="16" width="2.5" height="2.5" rx="0.5" fill="#93C5FD"/>
            <rect x="15.5" y="16" width="2.5" height="2.5" rx="0.5" fill="#93C5FD"/>
            <rect x="11" y="21" width="2.5" height="2.5" rx="0.5" fill="#60A5FA"/>
            <rect x="15.5" y="21" width="2.5" height="2.5" rx="0.5" fill="#60A5FA"/>
            <rect x="11" y="26" width="2.5" height="2.5" rx="0.5" fill="#3B82F6"/>
            <rect x="15.5" y="26" width="2.5" height="2.5" rx="0.5" fill="#3B82F6"/>
            <rect x="25.5" y="22" width="3.5" height="2.5" rx="0.5" fill="#C4B5FD"/>
            <rect x="25.5" y="27" width="3.5" height="2.5" rx="0.5" fill="#A78BFA"/>
            <!-- AI Circuit Node / Spark Above Building -->
            <path d="M27.5 6L28.8 9.2L32 10.5L28.8 11.8L27.5 15L26.2 11.8L23 10.5L26.2 9.2L27.5 6Z" fill="#38BDF8"/>
            <circle cx="14.5" cy="8.5" r="2" fill="#7C3AED"/>
            <path d="M16.5 8.5H23" stroke="#60A5FA" stroke-width="1.5" stroke-dasharray="2 2"/>
        </svg>
    </div>
    @unless($compact)
        <div class="flex flex-col leading-tight">
            <span class="text-sm font-extrabold tracking-tight text-white">AI OFFICE <span class="text-blue-400">MARKETING</span></span>
            <span class="text-[11px] font-medium text-slate-400">Your AI-Powered Digital Marketing Office</span>
        </div>
    @endunless
</div>
