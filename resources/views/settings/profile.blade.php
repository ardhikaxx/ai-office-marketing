@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
    <x-page-header title="Pengaturan Profil & Keamanan" subtitle="Kelola informasi akun, nomor kontak, dan kata sandi Anda." />
    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-6">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Informasi Profil</h2>
            <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div><label class="block text-grey-olive-300 mb-1">Nama Lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Alamat Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Nomor HP / WhatsApp</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Jabatan</label><input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                </div>
                <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Profil</button>
            </form>
        </div>

        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-6">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Ubah Kata Sandi</h2>
            <form method="POST" action="{{ route('settings.profile.password') }}" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div><label class="block text-grey-olive-300 mb-1">Kata Sandi Saat Ini</label><input type="password" name="current_password" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Kata Sandi Baru (Minimal 8 karakter)</label><input type="password" name="password" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Konfirmasi Kata Sandi Baru</label><input type="password" name="password_confirmation" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2.5 text-pearl-beige-50"></div>
                <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
@endsection
