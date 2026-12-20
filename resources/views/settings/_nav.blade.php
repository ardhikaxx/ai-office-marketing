<div class="mb-6 flex flex-wrap items-center gap-2 border-b border-charcoal-brown-800 pb-3 text-xs">
    <a href="{{ route('settings.project') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.project') ? 'bg-spicy-paprika-600 text-white' : 'bg-charcoal-brown-900 border border-charcoal-brown-800 text-grey-olive-300 hover:border-charcoal-brown-700 hover:text-pearl-beige-50' }}">
        Proyek & Profil Usaha
    </a>
    <a href="{{ route('settings.ai') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.ai') ? 'bg-spicy-paprika-600 text-white' : 'bg-charcoal-brown-900 border border-charcoal-brown-800 text-grey-olive-300 hover:border-charcoal-brown-700 hover:text-pearl-beige-50' }}">
        AI Provider (Gemini & Claude)
    </a>
    <a href="{{ route('settings.users') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.users') ? 'bg-spicy-paprika-600 text-white' : 'bg-charcoal-brown-900 border border-charcoal-brown-800 text-grey-olive-300 hover:border-charcoal-brown-700 hover:text-pearl-beige-50' }}">
        Akun Administrator
    </a>
    <a href="{{ route('settings.profile') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.profile') ? 'bg-spicy-paprika-600 text-white' : 'bg-charcoal-brown-900 border border-charcoal-brown-800 text-grey-olive-300 hover:border-charcoal-brown-700 hover:text-pearl-beige-50' }}">
        Profil Saya & Keamanan
    </a>
</div>
