<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kantor Virtual') — AI OFFICE MARKETING</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 CDN & Custom Theme Tokens -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('partials.theme-tokens')

    <!-- Lucide Icons, SweetAlert2 & Chart.js CDN -->
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            background-color: var(--color-charcoal-brown-950);
            color: var(--color-charcoal-brown-50);
        }
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: var(--color-charcoal-brown-950); }
        ::-webkit-scrollbar-thumb { background: var(--color-charcoal-brown-700); border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--color-dark-khaki-600); }
        .sidebar-collapsed #app-sidebar { width: 4.75rem; }
        .sidebar-collapsed .sidebar-label,
        .sidebar-collapsed .sidebar-badge,
        .sidebar-collapsed .sidebar-hint { display: none; }
        .sidebar-collapsed .sidebar-link { justify-content: center; padding-left: 0; padding-right: 0; }
        @media (max-width: 1023px) {
            #app-sidebar { transform: translateX(-100%); }
            body.mobile-sidebar-open #app-sidebar { transform: translateX(0); }
        }
        @keyframes tickerFade {
            0% { opacity: 0; transform: translateY(4px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .ticker-animate { animation: tickerFade 0.35s ease-out; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-charcoal-brown-950 text-charcoal-brown-100 antialiased selection:bg-spicy-paprika-600 selection:text-pearl-beige-50">
@php
    $isFullCanvas = View::hasSection('fullCanvas');
    $isOffice3d = request()->routeIs('office.index');
@endphp

<!-- Mobile Sidebar Backdrop -->
<div id="mobile-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-charcoal-brown-950/75 backdrop-blur-xs lg:hidden" onclick="toggleMobileSidebar(false)"></div>

<!-- Clean, Minimal Top Navigation Bar -->
<header class="fixed top-0 left-0 right-0 z-40 flex h-16 items-center justify-between border-b border-charcoal-brown-800 bg-grey-olive-900/95 px-4 sm:px-6 backdrop-blur-md">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="handleSidebarToggle()" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:border-spicy-paprika-500/60 hover:text-pearl-beige-50 transition cursor-pointer" title="Buka/Tutup Menu">
            <i data-lucide="menu" class="h-4 w-4"></i>
        </button>

        <a href="{{ route('office.index') }}" class="shrink-0">
            <span class="hidden sm:inline-flex"><x-brand-logo /></span>
            <span class="inline-flex sm:hidden"><x-brand-logo :compact="true" /></span>
        </a>

        @isset($activeProject)
            <div class="hidden md:block h-5 w-px bg-charcoal-brown-800"></div>
            <form method="POST" action="{{ route('projects.switch') }}" class="hidden md:flex items-center">
                @csrf
                <select name="project_id" onchange="this.form.submit()" aria-label="Pilih Usaha Aktif" class="h-9 max-w-[200px] truncate rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 text-xs font-semibold text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
                    @foreach($userProjects ?? [] as $proj)
                        <option value="{{ $proj->id }}" @selected($proj->id === $activeProject->id)>
                            {{ $proj->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endisset
    </div>

    <div class="flex items-center gap-2.5">
        @isset($aiConnectionStatus)
            <a href="{{ route('settings.ai') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition {{ $aiConnectionStatus['connected'] ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : 'border-pearl-beige-500/35 bg-pearl-beige-500/10 text-pearl-beige-200' }}" title="Status Koneksi AI">
                <span class="h-2 w-2 rounded-full {{ $aiConnectionStatus['connected'] ? 'bg-emerald-400' : 'bg-pearl-beige-400' }}"></span>
                <span>{{ $aiConnectionStatus['mode_label'] }}</span>
            </a>
        @endisset

        <a href="{{ $isOffice3d ? route('dashboard') : route('office.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-spicy-paprika-500/15 border border-spicy-paprika-500/40 px-3 py-1.5 text-xs font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white transition">
            <i data-lucide="{{ $isOffice3d ? 'layout-dashboard' : 'box' }}" class="h-3.5 w-3.5"></i>
            <span class="hidden sm:inline">{{ $isOffice3d ? 'Ringkasan 2D' : 'Kantor 3D' }}</span>
        </a>

        <!-- Notification Bell -->
        <div class="relative">
            <button type="button" onclick="toggleDropdown('notif-dropdown')" class="relative flex h-9 w-9 items-center justify-center rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:border-spicy-paprika-500/60 hover:text-pearl-beige-50 transition cursor-pointer" title="Notifikasi">
                <i data-lucide="bell" class="h-4 w-4"></i>
                @if(($unreadNotificationsCount ?? 0) > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-spicy-paprika-500 px-1 text-[10px] font-bold text-white">
                        {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                    </span>
                @endif
            </button>
            <div id="notif-dropdown" class="app-dropdown hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 shadow-2xl overflow-hidden z-50">
                <div class="flex items-center justify-between border-b border-charcoal-brown-800 px-4 py-3">
                    <span class="text-xs font-semibold text-pearl-beige-50">Notifikasi</span>
                    @if(($unreadNotificationsCount ?? 0) > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="text-[11px] font-medium text-spicy-paprika-400 hover:text-spicy-paprika-300 cursor-pointer">Tandai semua dibaca</button>
                        </form>
                    @endif
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-charcoal-brown-800/75">
                    @forelse($recentNotifications ?? [] as $notif)
                        <div class="px-4 py-3 hover:bg-charcoal-brown-800/60 {{ $notif->is_read ? 'opacity-65' : 'bg-spicy-paprika-500/5' }}">
                            <a href="{{ $notif->action_url ?: route('dashboard') }}" class="text-xs font-semibold text-pearl-beige-50 hover:text-spicy-paprika-300 block">{{ $notif->title }}</a>
                            <p class="mt-1 text-[11px] text-grey-olive-400">{{ $notif->message }}</p>
                        </div>
                    @empty
                        <div class="px-4 py-8 text-center text-xs text-grey-olive-400">Belum ada notifikasi baru.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="relative">
            <button type="button" onclick="toggleDropdown('profile-dropdown')" class="flex items-center gap-2 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-1 sm:pr-3 hover:border-spicy-paprika-500/60 transition cursor-pointer">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold text-white" style="background-color: {{ auth()->user()->avatar_color ?? '#B44418' }}">
                    {{ auth()->user()->initials() }}
                </span>
                <span class="hidden lg:block text-xs font-semibold text-pearl-beige-50 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
            </button>
            <div id="profile-dropdown" class="app-dropdown hidden absolute right-0 mt-2 w-52 rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-1.5 shadow-2xl z-50">
                <div class="border-b border-charcoal-brown-800 px-3 py-2 mb-1">
                    <p class="text-xs font-semibold text-pearl-beige-50 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-grey-olive-400">Administrator</p>
                </div>
                <a href="{{ route('settings.profile') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50">
                    <i data-lucide="user" class="h-3.5 w-3.5"></i> Profil Saya
                </a>
                <a href="{{ route('settings.project') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50">
                    <i data-lucide="store" class="h-3.5 w-3.5"></i> Info Warung & Menu
                </a>
                <a href="{{ route('settings.ai') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs text-grey-olive-300 hover:bg-charcoal-brown-800 hover:text-pearl-beige-50">
                    <i data-lucide="cpu" class="h-3.5 w-3.5"></i> Pengaturan AI
                </a>
                <div class="my-1 border-t border-charcoal-brown-800"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs text-rose-400 hover:bg-rose-500/10 cursor-pointer">
                        <i data-lucide="log-out" class="h-3.5 w-3.5"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<!-- Simplified Left Sidebar: Only 8 Clear, Everyday-Language Menus! -->
<aside id="app-sidebar" class="fixed top-16 bottom-9 left-0 z-40 w-60 border-r border-charcoal-brown-800 bg-grey-olive-900 transition-all duration-200 flex flex-col justify-between overflow-y-auto">
    <nav class="p-3.5 space-y-1.5">
        @php
            $navClass = fn (string|array $routes) => request()->routeIs($routes)
                ? 'sidebar-link group flex items-center gap-3 rounded-xl bg-spicy-paprika-500/15 border border-spicy-paprika-500/40 px-3.5 py-2.5 text-[13px] font-semibold text-pearl-beige-50'
                : 'sidebar-link group flex items-center gap-3 rounded-xl border border-transparent px-3.5 py-2.5 text-[13px] font-medium text-grey-olive-300 hover:bg-charcoal-brown-800/75 hover:text-pearl-beige-50 transition';
            $navIconClass = fn (string|array $routes) => request()->routeIs($routes)
                ? 'h-[18px] w-[18px] shrink-0 text-spicy-paprika-400'
                : 'h-[18px] w-[18px] shrink-0 text-dark-khaki-400 group-hover:text-spicy-paprika-300 transition';
        @endphp

        @isset($activeProject)
            <form method="POST" action="{{ route('projects.switch') }}" class="md:hidden mb-3">
                @csrf
                <select name="project_id" onchange="this.form.submit()" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-xs font-semibold text-pearl-beige-50">
                    @foreach($userProjects ?? [] as $proj)
                        <option value="{{ $proj->id }}" @selected($proj->id === $activeProject->id)>{{ $proj->name }}</option>
                    @endforeach
                </select>
            </form>
        @endisset

        <a href="{{ route('office.index') }}" class="{{ $navClass(['office.index', 'office.2d']) }}" title="Kantor 3D">
            <i data-lucide="box" class="{{ $navIconClass(['office.index', 'office.2d']) }}"></i>
            <span class="sidebar-label">Kantor 3D</span>
        </a>

        <a href="{{ route('dashboard') }}" class="{{ $navClass('dashboard') }}" title="Ringkasan">
            <i data-lucide="layout-dashboard" class="{{ $navIconClass('dashboard') }}"></i>
            <span class="sidebar-label">Ringkasan</span>
        </a>

        <a href="{{ route('agents.index') }}" class="{{ $navClass(['agents.*', 'divisions.*', 'chat.*']) }}" title="Tim AI & Divisi">
            <i data-lucide="bot" class="{{ $navIconClass(['agents.*', 'divisions.*', 'chat.*']) }}"></i>
            <span class="sidebar-label">Tim AI (7 Divisi)</span>
        </a>

        <a href="{{ route('tasks.index') }}" class="{{ $navClass(['tasks.*', 'timeline.*', 'ai-results.*']) }}" title="Tugas & Jadwal">
            <i data-lucide="check-square" class="{{ $navIconClass(['tasks.*', 'timeline.*', 'ai-results.*']) }}"></i>
            <span class="sidebar-label">Tugas & Jadwal</span>
        </a>

        <a href="{{ route('content.studio') }}" class="{{ $navClass(['content.*', 'media.*', 'promotions.*', 'partnerships.*']) }}" title="Konten & Promo">
            <i data-lucide="sparkles" class="{{ $navIconClass(['content.*', 'media.*', 'promotions.*', 'partnerships.*']) }}"></i>
            <span class="sidebar-label">Konten & Promo</span>
        </a>

        <a href="{{ route('kpis.index') }}" class="{{ $navClass(['kpis.*', 'targets.*', 'customers.*', 'orders.*']) }}" title="Pelanggan & Data">
            <i data-lucide="trending-up" class="{{ $navIconClass(['kpis.*', 'targets.*', 'customers.*', 'orders.*']) }}"></i>
            <span class="sidebar-label">Pelanggan & Data</span>
        </a>

        <a href="{{ route('approvals.index') }}" class="{{ $navClass('approvals.*') }}" title="Persetujuan">
            <i data-lucide="shield-check" class="{{ $navIconClass('approvals.*') }}"></i>
            <span class="sidebar-label flex-1">Persetujuan</span>
            @if(($pendingApprovalsCount ?? 0) > 0)
                <span class="sidebar-badge rounded-full bg-pearl-beige-500/20 border border-pearl-beige-400/40 px-2 py-0.5 text-[11px] font-bold text-pearl-beige-200">{{ $pendingApprovalsCount }}</span>
            @endif
        </a>

        <a href="{{ route('budgets.index') }}" class="{{ $navClass(['budgets.*', 'expenses.*', 'reports.*']) }}" title="Keuangan & Laporan">
            <i data-lucide="wallet" class="{{ $navIconClass(['budgets.*', 'expenses.*', 'reports.*']) }}"></i>
            <span class="sidebar-label">Keuangan & Laporan</span>
        </a>
    </nav>

    <!-- Bottom Settings Link + Friendly Quick Tip -->
    <div class="p-3.5 border-t border-charcoal-brown-800/80 space-y-2">
        <a href="{{ route('settings.project') }}" class="{{ $navClass(['settings.*']) }}" title="Pengaturan">
            <i data-lucide="settings" class="{{ $navIconClass(['settings.*']) }}"></i>
            <span class="sidebar-label">Pengaturan</span>
        </a>
        <div class="sidebar-hint rounded-xl border border-dark-khaki-800/80 bg-dark-khaki-950/90 px-3 py-2.5 text-[11px] text-grey-olive-300 leading-relaxed">
            Bingung mulai dari mana? Buka <a href="{{ route('agents.chat', 'strategist') }}" class="font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300 hover:underline">Chat Strategist</a> dan tanyakan langsung.
        </div>
    </div>
</aside>

<!-- Main Workspace Content -->
<main id="app-main" class="pt-16 pb-9 lg:pl-60 transition-all duration-200 min-h-screen">
    @if($isFullCanvas)
        @yield('content')
    @else
        <div class="mx-auto max-w-[1320px] px-4 py-6 sm:px-7">
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-rose-500/35 bg-rose-500/10 p-4 text-xs text-rose-200">
                    <p class="font-semibold text-rose-300 mb-1">Mohon periksa kembali isian Anda:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    @endif
</main>

<!-- Compact Bottom Activity Ticker & Live Clock -->
<footer class="fixed bottom-0 left-0 right-0 z-30 flex h-9 items-center justify-between border-t border-charcoal-brown-800 bg-charcoal-brown-950/95 px-4 text-[11px] text-grey-olive-300 backdrop-blur-md">
    <div class="flex items-center gap-2.5 min-w-0">
        <span class="inline-flex shrink-0 items-center gap-1.5 text-emerald-400 font-semibold">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Kantor Aktif
        </span>
        <span class="text-charcoal-brown-600">|</span>
        <span id="office-activity-ticker" class="truncate text-grey-olive-300 ticker-animate">
            {{ $officeActivityFeed[0] ?? 'Seluruh 7 AI Agent siap membantu aktivitas Digital Marketing Anda.' }}
        </span>
    </div>
    <div class="hidden md:flex items-center gap-3 shrink-0 text-[11px] text-grey-olive-400">
        <span id="live-office-clock" class="font-mono text-[10px] text-grey-olive-400">{{ now()->format('d M Y • H:i') }} WIB</span>
        <span class="text-charcoal-brown-600">•</span>
        <span class="text-[10px] text-dark-khaki-400">AI OFFICE MARKETING</span>
    </div>
</footer>

<script>
    function initIcons() {
        if (window.lucide) window.lucide.createIcons();
    }
    document.addEventListener('DOMContentLoaded', initIcons);

    function handleSidebarToggle() {
        if (window.innerWidth < 1024) {
            toggleMobileSidebar();
        } else {
            document.body.classList.toggle('sidebar-collapsed');
            const main = document.getElementById('app-main');
            if (document.body.classList.contains('sidebar-collapsed')) {
                main.classList.remove('lg:pl-60');
                main.classList.add('lg:pl-[4.75rem]');
                localStorage.setItem('aom_sidebar_collapsed', '1');
            } else {
                main.classList.remove('lg:pl-[4.75rem]');
                main.classList.add('lg:pl-60');
                localStorage.setItem('aom_sidebar_collapsed', '0');
            }
            window.dispatchEvent(new Event('resize'));
        }
    }

    function toggleMobileSidebar(forceState) {
        const open = typeof forceState === 'boolean'
            ? forceState
            : !document.body.classList.contains('mobile-sidebar-open');
        document.body.classList.toggle('mobile-sidebar-open', open);
        document.getElementById('mobile-sidebar-backdrop')?.classList.toggle('hidden', !open);
    }

    if (window.innerWidth >= 1024 && localStorage.getItem('aom_sidebar_collapsed') === '1') {
        document.body.classList.add('sidebar-collapsed');
        const main = document.getElementById('app-main');
        main?.classList.remove('lg:pl-60');
        main?.classList.add('lg:pl-[4.75rem]');
    }

    function toggleDropdown(id) {
        document.querySelectorAll('.app-dropdown').forEach(el => {
            if (el.id !== id) el.classList.add('hidden');
        });
        document.getElementById(id)?.classList.toggle('hidden');
    }
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('.app-dropdown').forEach(el => el.classList.add('hidden'));
        }
    });

    function updateOfficeClock() {
        const el = document.getElementById('live-office-clock');
        if (!el) return;
        const formatter = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit', hour12: false
        });
        el.textContent = formatter.format(new Date()) + ' WIB';
    }
    setInterval(updateOfficeClock, 30000);
    updateOfficeClock();

    const activityMessages = @json($officeActivityFeed ?? ['Seluruh 7 AI Agent siap membantu aktivitas Digital Marketing Anda.']);
    let activityIndex = 0;
    setInterval(() => {
        const el = document.getElementById('office-activity-ticker');
        if (!el || activityMessages.length <= 1) return;
        activityIndex = (activityIndex + 1) % activityMessages.length;
        el.classList.remove('ticker-animate');
        void el.offsetWidth;
        el.textContent = activityMessages[activityIndex];
        el.classList.add('ticker-animate');
    }, 6000);

    window.AomToast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3200,
        timerProgressBar: true,
        background: '#1b1b18',
        color: '#f3f3f1',
    });

    window.confirmFormSubmit = function (formEl, title, text, confirmText = 'Ya, Lanjutkan') {
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'Batal',
            background: '#1b1b18',
            color: '#f3f3f1',
            confirmButtonColor: '#b44418',
            cancelButtonColor: '#525247',
        }).then((result) => {
            if (result.isConfirmed) formEl.submit();
        });
        return false;
    };

    window.copyTextToClipboard = function (text, label = 'Teks berhasil disalin!') {
        navigator.clipboard.writeText(text).then(() => {
            window.AomToast.fire({ icon: 'success', title: label });
        }).catch(() => {
            window.AomToast.fire({ icon: 'error', title: 'Gagal menyalin teks.' });
        });
    };

    @if(session('success'))
        window.AomToast.fire({ icon: 'success', title: @json(session('success')) });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Perhatian', text: @json(session('error')), background: '#1b1b18', color: '#f3f3f1', confirmButtonColor: '#b44418' });
    @endif
    @if(session('warning'))
        window.AomToast.fire({ icon: 'warning', title: @json(session('warning')) });
    @endif
</script>
@stack('scripts')
</body>
</html>
