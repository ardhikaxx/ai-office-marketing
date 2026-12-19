@extends('layouts.app')

@section('title', 'Media Assets')

@section('content')
    <x-page-header
        title="Galeri Foto & Media Assets"
        subtitle="Simpan foto menu, video pendek, poster promosi, dan banner agar rapi dan mudah dipakai ulang."
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5 h-fit">
            <h2 class="text-sm font-bold text-white mb-4">Unggah Aset Visual Baru</h2>
            <form method="POST" action="{{ route('media.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div><label class="block text-slate-300 mb-1">Judul Aset</label><input type="text" name="title" required placeholder="Contoh: Foto Menu Ayam Geprek 45 Derajat" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></div>
                <div>
                    <label class="block text-slate-300 mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        @foreach(['Foto Menu', 'Video', 'Poster', 'Banner', 'Story', 'UGC', 'Lainnya'] as $cat)<option>{{ $cat }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Divisi Pengguna</label>
                    <select name="division_id" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white">
                        @foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-slate-300 mb-1">File (JPG, PNG, WEBP, MP4, PDF — maks 10MB)</label><input type="file" name="asset_file" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-slate-300"></div>
                <div><label class="block text-slate-300 mb-1">Catatan</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-white"></textarea></div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-500 cursor-pointer">Unggah ke Galeri</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-[#243253] bg-[#11182C] p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="text-sm font-bold text-white">Galeri Aset Visual</h3>
                <form method="GET" action="{{ route('media.index') }}" class="flex gap-2 text-xs">
                    <select name="category" onchange="this.form.submit()" class="rounded-xl border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                        <option value="">Semua Kategori</option>
                        @foreach(['Foto Menu', 'Video', 'Poster', 'Banner', 'Story', 'UGC', 'Lainnya'] as $cat)<option @selected(request('category') === $cat)>{{ $cat }}</option>@endforeach
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($assets as $asset)
                    <div class="rounded-2xl border border-[#243253] bg-[#0D1426] overflow-hidden flex flex-col">
                        <div class="h-40 bg-[#18233D] flex items-center justify-center overflow-hidden">
                            @if($asset->isImage())
                                <img src="{{ asset('storage/' . $asset->file_path) }}" alt="{{ $asset->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="text-center text-slate-400">
                                    <i data-lucide="file-video" class="mx-auto h-8 w-8 mb-1"></i>
                                    <span class="text-[11px]">{{ $asset->file_name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-3.5 text-xs flex-1 flex flex-col justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-semibold text-pink-300">{{ $asset->category }} • {{ $asset->division?->short_name ?? 'Umum' }}</span>
                                <h4 class="font-bold text-white mt-0.5 truncate">{{ $asset->title }}</h4>
                                <p class="text-[11px] text-slate-400">{{ $asset->formattedSize() }} • {{ $asset->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-[#1E2B48]">
                                <a href="{{ asset('storage/' . $asset->file_path) }}" target="_blank" class="text-blue-400 hover:underline">Buka / Unduh</a>
                                <form method="POST" action="{{ route('media.destroy', $asset) }}" onsubmit="return confirmFormSubmit(this, 'Hapus Aset?', 'File ini akan dihapus permanen.', 'Ya, Hapus')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2"><x-empty-state icon="image" title="Galeri aset masih kosong" description="Unggah foto menu, desain poster, banner, atau video Reels di formulir sebelah kiri." /></div>
                @endforelse
            </div>
            @if($assets->hasPages())
                <div class="mt-4">{{ $assets->links() }}</div>
            @endif
        </div>
    </div>
@endsection
