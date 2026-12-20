@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-pearl-beige-50">Masuk ke Kantor Virtual</h1>
        <p class="mt-2 text-sm text-grey-olive-400">Kelola 7 divisi Digital Marketing warung makan Anda bersama 7 AI Agent terstruktur.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-grey-olive-300">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-spicy-paprika-400 hover:text-spicy-paprika-300">Lupa kata sandi?</a>
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-xs text-grey-olive-300 cursor-pointer select-none">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-charcoal-brown-700 bg-charcoal-brown-900 text-spicy-paprika-600 focus:ring-spicy-paprika-500">
            Ingat sesi saya di perangkat ini
        </label>

        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-3 text-sm font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
            <span>Masuk ke Office 3D</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
    </form>

    @if(app()->isLocal())
        <div class="mt-6 rounded-2xl border border-dark-khaki-700/70 bg-dark-khaki-900/90 p-4">
            <p class="text-xs font-semibold text-pearl-beige-300 mb-2">Akun Demo Pengujian Lokal (Warung Makan Sejahtera)</p>
            <button type="button" onclick="fillDemoLogin('admin@aiofficemarketing.local', 'Admin12345!')" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3 text-left hover:border-spicy-paprika-500 transition cursor-pointer flex items-center justify-between gap-2">
                <div>
                    <span class="block text-xs font-semibold text-pearl-beige-50">Administrator / Pemilik Usaha</span>
                    <span class="block text-[11px] text-grey-olive-400">admin@aiofficemarketing.local</span>
                </div>
                <span class="rounded-lg bg-spicy-paprika-500/20 px-2.5 py-1 text-[11px] font-semibold text-spicy-paprika-300">Isi Otomatis</span>
            </button>
        </div>
        <script>
            function fillDemoLogin(email, password) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = password;
            }
        </script>
    @endif

    <p class="mt-6 text-center text-xs text-grey-olive-400">
        Belum memiliki kantor virtual?
        <a href="{{ route('register') }}" class="font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300">Daftar Sekarang</a>
    </p>
@endsection
