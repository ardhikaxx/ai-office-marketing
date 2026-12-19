@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <x-page-header title="Manajemen Anggota & Hak Akses Divisi" subtitle="Khusus Administrator: kelola akun Administrator & Member/Staff serta pembatasan akses divisi pada proyek aktif." />
    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-4">Tambah Anggota Baru</h2>
            <form method="POST" action="{{ route('settings.users.store') }}" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-slate-300 mb-1">Nama Lengkap</label><input type="text" name="name" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div><label class="block text-slate-300 mb-1">Email</label><input type="email" name="email" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-slate-300 mb-1">Peran</label>
                        <select name="role" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-2 text-white">
                            <option value="member">Member / Staff</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div><label class="block text-slate-300 mb-1">Jabatan</label><input type="text" name="job_title" placeholder="Staff Konten" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                </div>
                <div><label class="block text-slate-300 mb-1">Kata Sandi Awal</label><input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div>
                    <label class="block text-slate-300 mb-1">Hak Akses Divisi (Kosongkan = Semua 7 Divisi)</label>
                    <div class="space-y-1 max-h-36 overflow-y-auto rounded-xl border border-[#243253] bg-[#0D1426] p-2.5">
                        @foreach($divisions as $d)
                            <label class="flex items-center gap-2 text-[11px] text-slate-300">
                                <input type="checkbox" name="allowed_divisions[]" value="{{ $d->id }}" class="rounded border-[#243253] bg-[#11182C] text-blue-600">
                                {{ $d->code }} — {{ $d->short_name }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Tambah Anggota</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
            <div class="border-b border-[#243253] bg-[#0D1426] px-5 py-3.5"><h3 class="text-sm font-bold text-white">Daftar Pengguna Sistem ({{ $users->count() }})</h3></div>
            <div class="divide-y divide-[#1E2B48]">
                @foreach($users as $u)
                    <form method="POST" action="{{ route('settings.users.update', $u) }}" class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        @csrf @method('PATCH')
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg text-xs font-bold text-white" style="background-color: {{ $u->avatar_color ?? '#2563EB' }}">{{ $u->initials() }}</span>
                            <div>
                                <p class="font-bold text-white">{{ $u->name }} @if($u->id === auth()->id()) <span class="text-[10px] text-blue-400">(Anda)</span> @endif</p>
                                <p class="text-[11px] text-slate-400">{{ $u->email }} • {{ $u->job_title }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select name="role" class="rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                                <option value="admin" @selected($u->role === 'admin')>Administrator</option>
                                <option value="member" @selected($u->role === 'member')>Member / Staff</option>
                            </select>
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
