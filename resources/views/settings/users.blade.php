@extends('layouts.app')

@section('title', 'Akun Administrator')

@section('content')
    <x-page-header title="Manajemen Akun Administrator" subtitle="Sistem menggunakan satu peran tunggal (Administrator) sehingga setiap akun yang terdaftar memiliki akses penuh ke seluruh proyek dan fitur." />
    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-4">Tambah Akun Administrator</h2>
            <form method="POST" action="{{ route('settings.users.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-slate-300 mb-1">Nama Lengkap</label><input type="text" name="name" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Email</label><input type="email" name="email" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Jabatan / Keterangan</label><input type="text" name="job_title" value="Administrator" placeholder="Pemilik Usaha / Administrator" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Kata Sandi Awal</label><input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Tambah Administrator</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5"><h3 class="text-sm font-bold text-white">Daftar Akun Administrator ({{ $users->count() }})</h3></div>
            <div class="divide-y divide-[#1E2B48]">
                @foreach($users as $u)
                    <form method="POST" action="{{ route('settings.users.update', $u) }}" class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        @csrf @method('PATCH')
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg text-xs font-bold text-white" style="background-color: {{ $u->avatar_color ?? '#2563EB' }}">{{ $u->initials() }}</span>
                            <div>
                                <p class="font-bold text-white">
                                    {{ $u->name }}
                                    <span class="ml-1 rounded bg-blue-500/15 px-1.5 py-0.5 text-[10px] font-semibold text-blue-300">Administrator</span>
                                    @if($u->id === auth()->id()) <span class="text-[10px] text-emerald-400">(Anda)</span> @endif
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $u->email }} • {{ $u->job_title ?: 'Administrator' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select name="is_active" class="rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                                <option value="1" @selected($u->is_active)>Aktif</option>
                                <option value="0" @selected(! $u->is_active)>Nonaktif</option>
                            </select>
                            <button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Simpan</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endsection
