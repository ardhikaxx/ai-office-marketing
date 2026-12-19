@extends('layouts.auth')

@section('title', 'Buat Kata Sandi Baru')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-white">Buat Kata Sandi Baru</h1>
        <p class="mt-2 text-sm text-slate-400">Masukkan kata sandi baru minimal 8 karakter untuk mengamankan akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3 text-sm text-white focus:border-blue-500 focus:outline-none">
            @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            @error('password')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
        </div>

        <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-500 transition cursor-pointer">
            Simpan Kata Sandi Baru
        </button>
    </form>
@endsection
