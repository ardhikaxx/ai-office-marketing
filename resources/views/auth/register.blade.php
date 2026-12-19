@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-white">Buat Kantor Virtual Anda</h1>
        <p class="mt-2 text-sm text-slate-400">Otomatis dilengkapi 7 ruangan divisi AI Agent dan 93 tugas framework pemasaran 12 minggu.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="business_name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Usaha / Warung Makan</label>
            <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" required placeholder="Contoh: Warung Makan Nusantara" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            @error('business_name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('email')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor WhatsApp</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('password')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-500 transition cursor-pointer">
            <span>Buat Akun & Masuk Kantor</span>
            <i data-lucide="sparkles" class="h-4 w-4"></i>
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-400">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-blue-400 hover:text-blue-300">Masuk di sini</a>
    </p>
@endsection
