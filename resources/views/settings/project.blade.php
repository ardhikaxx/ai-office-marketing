@extends('layouts.app')

@section('title', 'Project Settings')

@section('content')
    <x-page-header
        title="Pengaturan Proyek & Profil Usaha"
        subtitle="Seluruh 7 AI Agent membaca profil warung, jam operasional, USP, dan daftar menu dari halaman ini secara otomatis."
        :simulation="$project->is_demo"
    >
        <button type="button" onclick="document.getElementById('modal-new-project').classList.remove('hidden')" class="inline-flex items-center gap-2 rounded-xl bg-spicy-paprika-600 px-4 py-2 text-xs font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Buat Proyek Baru
        </button>
    </x-page-header>

    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Business Profile Form -->
        <div class="lg:col-span-7 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-6">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Informasi Usaha Proyek Aktif: {{ $project->name }}</h2>
            <form method="POST" action="{{ route('settings.project.profile') }}" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Nama Proyek</label><input type="text" name="project_name" value="{{ old('project_name', $project->name) }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Nama Warung / Usaha</label><input type="text" name="business_name" value="{{ old('business_name', $profile?->business_name ?? $project->name) }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Kategori Bisnis</label><input type="text" name="business_category" value="{{ old('business_category', $profile?->business_category) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Nomor WhatsApp</label><input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $profile?->whatsapp_number) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Deskripsi Usaha</label><textarea name="description" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">{{ old('description', $profile?->description) }}</textarea></div>
                <div><label class="block text-grey-olive-300 mb-1">Alamat Lengkap</label><textarea name="address" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">{{ old('address', $profile?->address) }}</textarea></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Jam Operasional</label><input type="text" name="operating_hours" value="{{ old('operating_hours', $profile?->operating_hours) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Jam Ramai</label><input type="text" name="peak_hours" value="{{ old('peak_hours', $profile?->peak_hours) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Jam Sepi</label><input type="text" name="quiet_hours" value="{{ old('quiet_hours', $profile?->quiet_hours) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Target Pelanggan</label><textarea name="target_customers" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">{{ old('target_customers', $profile?->target_customers) }}</textarea></div>
                <div><label class="block text-grey-olive-300 mb-1">Unique Selling Proposition (USP)</label><textarea name="usp" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">{{ old('usp', $profile?->usp) }}</textarea></div>
                <div><label class="block text-grey-olive-300 mb-1">Catatan Kompetitor Sekitar</label><textarea name="competitor_notes" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50">{{ old('competitor_notes', $profile?->competitor_notes) }}</textarea></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Instagram</label><input type="text" name="instagram_handle" value="{{ old('instagram_handle', $profile?->instagram_handle) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">TikTok</label><input type="text" name="tiktok_handle" value="{{ old('tiktok_handle', $profile?->tiktok_handle) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Facebook</label><input type="text" name="facebook_page" value="{{ old('facebook_page', $profile?->facebook_page) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Website</label><input type="text" name="website_url" value="{{ old('website_url', $profile?->website_url) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Google Maps</label><input type="text" name="google_maps_url" value="{{ old('google_maps_url', $profile?->google_maps_url) }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Profil Usaha</button>
            </form>
        </div>

        <!-- Business Menus Manager -->
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h2 class="text-sm font-bold text-pearl-beige-50 mb-3">Tambah Daftar Menu & Harga</h2>
                <form method="POST" action="{{ route('settings.menus.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div><label class="block text-grey-olive-300 mb-1">Nama Menu</label><input type="text" name="name" required placeholder="Contoh: Nasi Ayam Geprek Sambal Matah" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                    <div class="grid grid-cols-3 gap-2">
                        <div><label class="block text-grey-olive-300 mb-1">Kategori</label><select name="category" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2 py-2 text-pearl-beige-50"><option>Makanan Utama</option><option>Paket Hemat</option><option>Paket Keluarga</option><option>Lauk Tambahan</option><option>Minuman</option></select></div>
                        <div><label class="block text-grey-olive-300 mb-1">Harga Jual</label><input type="number" name="price" required placeholder="15000" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50"></div>
                        <div><label class="block text-grey-olive-300 mb-1">HPP (Opsional)</label><input type="number" name="cost_price" placeholder="8500" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50"></div>
                    </div>
                    <label class="flex items-center gap-2 text-grey-olive-300"><input type="checkbox" name="is_bestseller" value="1" class="rounded border-charcoal-brown-700 bg-charcoal-brown-950 text-spicy-paprika-600"> Tandai sebagai Menu Terlaris (Bestseller)</label>
                    <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Tambahkan Menu</button>
                </form>
            </div>

            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Daftar Menu Proyek ({{ $menus->count() }})</h3>
                <div class="divide-y divide-charcoal-brown-800/75 text-xs max-h-[420px] overflow-y-auto">
                    @forelse($menus as $m)
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-pearl-beige-50">
                                    {{ $m->name }}
                                    @if($m->is_bestseller)<span class="ml-1 rounded bg-pearl-beige-500/15 px-1.5 py-0.5 text-[10px] text-pearl-beige-200">Bestseller</span>@endif
                                </p>
                                <p class="text-[11px] text-grey-olive-400">{{ $m->category }} • <span class="font-mono text-emerald-300">Rp{{ number_format((float) $m->price, 0, ',', '.') }}</span> @if($m->marginPercent() !== null) • Margin {{ $m->marginPercent() }}% @endif</p>
                            </div>
                            <form method="POST" action="{{ route('settings.menus.destroy', $m) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="py-4 text-center text-grey-olive-400">Belum ada daftar menu.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buat Proyek Baru -->
    <div id="modal-new-project" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-charcoal-brown-950/80 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-charcoal-brown-700 bg-charcoal-brown-900 p-6 text-xs shadow-2xl">
            <h2 class="text-base font-bold text-pearl-beige-50 mb-2">Buat Proyek Digital Marketing Baru</h2>
            <p class="text-grey-olive-400 mb-4">Proyek baru otomatis dibuatkan 7 ruangan divisi, 7 AI Agent, 93 tugas framework 12 minggu, dan slot KPI.</p>
            <form method="POST" action="{{ route('settings.project.store') }}" class="space-y-3">
                @csrf
                <div><label class="block text-grey-olive-300 mb-1">Nama Usaha / Proyek</label><input type="text" name="name" required placeholder="Contoh: Warung Soto Betawi Maju" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div><label class="block text-grey-olive-300 mb-1">Kategori Bisnis</label><input type="text" name="business_category" value="Warung Makan / Kuliner" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div><label class="block text-grey-olive-300 mb-1">Nomor WhatsApp</label><input type="text" name="whatsapp_number" placeholder="62812xxx" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div><label class="block text-grey-olive-300 mb-1">Alamat Singkat</label><input type="text" name="address" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-new-project').classList.add('hidden')" class="rounded-xl border border-charcoal-brown-800 px-4 py-2 text-grey-olive-300 hover:text-pearl-beige-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Buat Proyek</button>
                </div>
            </form>
        </div>
    </div>
@endsection
