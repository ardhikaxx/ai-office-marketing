@extends('layouts.app')

@section('title', 'Akun Administrator')

@section('content')
    <x-page-header title="Manajemen Akun Administrator" subtitle="Sistem menggunakan satu peran tunggal (Administrator) sehingga setiap akun yang terdaftar memiliki akses penuh ke seluruh proyek dan fitur." />
    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Tambah Akun Administrator</h2>
            <form method="POST" action="{{ route('settings.users.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-grey-olive-300 mb-1">Nama Lengkap</label><input type="text" name="name" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Email</label><input type="email" name="email" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Jabatan / Keterangan</label><input type="text" name="job_title" value="Administrator" placeholder="Pemilik Usaha / Administrator" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Kata Sandi Awal</label><input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Tambah Administrator</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5"><h3 class="text-sm font-bold text-pearl-beige-50">Daftar Akun Administrator ({{ $users->count() }})</h3></div>
            <div class="divide-y divide-charcoal-brown-800/75">
                @foreach($users as $u)
                    <form method="POST" action="{{ route('settings.users.update', $u) }}" class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        @csrf @method('PATCH')
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg text-xs font-bold text-white" style="background-color: {{ $u->avatar_color ?? '#B44418' }}">{{ $u->initials() }}</span>
                            <div>
                                <p class="font-bold text-pearl-beige-50">
                                    {{ $u->name }}
                                    <span class="ml-1 rounded bg-spicy-paprika-500/15 px-1.5 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">Administrator</span>
                                    @if($u->id === auth()->id()) <span class="text-[10px] text-emerald-400">(Anda)</span> @endif
                                </p>
                                <p class="text-[11px] text-grey-olive-400">{{ $u->email }} • {{ $u->job_title ?: 'Administrator' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select name="is_active" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50">
                                <option value="1" @selected($u->is_active)>Aktif</option>
                                <option value="0" @selected(! $u->is_active)>Nonaktif</option>
                            </select>
                            <button type="submit" class="rounded-lg bg-spicy-paprika-600 px-3 py-1.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endsection
