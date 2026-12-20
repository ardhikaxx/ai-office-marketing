@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-pearl-beige-50">Buat Akun</h1>
        <p class="mt-1.5 text-sm text-grey-olive-400">Mulai kelola pemasaran 12 minggu dengan 7 AI Agent.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Budi Santoso" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="business_name" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Nama Usaha</label>
            <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" required placeholder="Warung Makan Nusantara" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            @error('business_name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="email" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
                @error('email')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">WhatsApp</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required placeholder="Min. 8 karakter" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
                @error('password')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-grey-olive-300 mb-1.5">Konfirmasi Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi sandi" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-4 py-2.5 text-sm text-pearl-beige-50 placeholder-grey-olive-500 focus:border-spicy-paprika-400 focus:outline-none">
            </div>
        </div>

        <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 px-4 py-3 text-sm font-semibold text-white hover:bg-spicy-paprika-500 transition cursor-pointer">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-grey-olive-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-spicy-paprika-400 hover:text-spicy-paprika-300">Masuk</a>
    </p>
@endsection
