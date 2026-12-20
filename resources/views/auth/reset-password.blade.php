@extends('layouts.auth')

@section('title', 'Buat Kata Sandi Baru')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-pearl-beige-50">Buat Kata Sandi Baru</h1>
        <p class="mt-2 text-sm text-grey-olive-400">Masukkan kata sandi baru minimal 8 karakter untuk mengamankan akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 focus:border-spicy-paprika-400 focus:outline-none">
            @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('password')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
        </div>

        <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 px-4 py-3 text-sm font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
            Simpan Kata Sandi Baru
        </button>
    </form>
@endsection
