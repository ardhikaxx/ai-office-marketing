@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-white">Masuk ke Kantor Virtual</h1>
        <p class="mt-2 text-sm text-slate-400">Kelola 7 divisi Digital Marketing warung makan Anda bersama 7 AI Agent terstruktur.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-300">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-400 hover:text-blue-300">Lupa kata sandi?</a>
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer select-none">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#243253] bg-[#11182C] text-blue-600 focus:ring-blue-500">
            Ingat sesi saya di perangkat ini
        </label>

        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-500 transition cursor-pointer">
            <span>Masuk ke Office 3D</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
    </form>

    @if(app()->isLocal())
        <div class="mt-6 rounded-2xl border border-[#243253] bg-[#11182C] p-4">
            <p class="text-xs font-semibold text-blue-300 mb-2">Akun Demo Pengujian Lokal (Warung Makan Sejahtera)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[11px]">
                <button type="button" onclick="fillDemoLogin('admin@aiofficemarketing.local', 'Admin12345!')" class="rounded-xl border border-[#243253] bg-[#18233D] p-2.5 text-left hover:border-blue-500 transition cursor-pointer">
                    <span class="block font-semibold text-white">Administrator / Pemilik</span>
                    <span class="block text-slate-400 truncate">admin@aiofficemarketing.local</span>
                    <span class="block text-blue-400 mt-0.5">Klik untuk isi otomatis</span>
                </button>
                <button type="button" onclick="fillDemoLogin('staff@aiofficemarketing.local', 'Staff12345!')" class="rounded-xl border border-[#243253] bg-[#18233D] p-2.5 text-left hover:border-violet-500 transition cursor-pointer">
                    <span class="block font-semibold text-white">Member / Staff</span>
                    <span class="block text-slate-400 truncate">staff@aiofficemarketing.local</span>
                    <span class="block text-violet-400 mt-0.5">Klik untuk isi otomatis</span>
                </button>
            </div>
        </div>
        <script>
            function fillDemoLogin(email, password) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = password;
            }
        </script>
    @endif

    <p class="mt-6 text-center text-xs text-slate-400">
        Belum memiliki kantor virtual?
        <a href="{{ route('register') }}" class="font-semibold text-blue-400 hover:text-blue-300">Daftar Sekarang</a>
    </p>
@endsection
