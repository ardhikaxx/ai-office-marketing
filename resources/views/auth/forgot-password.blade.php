@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-pearl-beige-50">Atur Ulang Kata Sandi</h1>
        <p class="mt-2 text-sm text-grey-olive-400">Masukkan email terdaftar Anda untuk membuat tautan atur ulang kata sandi.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-3 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 px-4 py-3 text-sm font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
            Kirim Tautan Atur Ulang
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-grey-olive-400">
        Kembali ke halaman <a href="{{ route('login') }}" class="font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300">Masuk</a>
    </p>
@endsection
