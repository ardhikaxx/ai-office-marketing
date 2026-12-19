<div class="mb-6 flex flex-wrap items-center gap-2 border-b border-[#243253] pb-3 text-xs">
    <a href="{{ route('settings.project') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.project') ? 'bg-blue-600 text-white' : 'bg-[#11182C] border border-[#243253] text-slate-300 hover:text-white' }}">
        Proyek & Profil Usaha
    </a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('settings.ai') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.ai') ? 'bg-blue-600 text-white' : 'bg-[#11182C] border border-[#243253] text-slate-300 hover:text-white' }}">
            AI Provider (Gemini & Claude)
        </a>
        <a href="{{ route('settings.users') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.users') ? 'bg-blue-600 text-white' : 'bg-[#11182C] border border-[#243253] text-slate-300 hover:text-white' }}">
            Manajemen Anggota & Hak Akses
        </a>
    @endif
    <a href="{{ route('settings.profile') }}" class="rounded-xl px-4 py-2 font-semibold transition {{ request()->routeIs('settings.profile') ? 'bg-blue-600 text-white' : 'bg-[#11182C] border border-[#243253] text-slate-300 hover:text-white' }}">
        Profil Saya & Keamanan
    </a>
</div>
