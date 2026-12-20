@extends('layouts.app')

@section('title', 'Content Calendar')

@section('content')
    <x-page-header
        title="Kalender Konten"
        subtitle="Atur jadwal posting mingguan & bulanan untuk Instagram, TikTok, Facebook, dan Website."
    />

    @include('partials.tabs-content')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h2 class="text-sm font-bold text-pearl-beige-50 mb-4">Tambah Jadwal Konten</h2>
            <form method="POST" action="{{ route('content.calendar.store') }}" class="space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Tanggal</label><input type="date" name="planned_date" value="{{ now()->addDay()->toDateString() }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                    <div><label class="block text-grey-olive-300 mb-1">Jam Tayang</label><input type="text" name="planned_time" value="11:30" placeholder="11:30" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Judul Jadwal</label><input type="text" name="title" required placeholder="Contoh: Reels Proses Ulek Sambal" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-grey-olive-300 mb-1">Platform</label><select name="platform" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::PLATFORMS as $pl)<option>{{ $pl }}</option>@endforeach</select></div>
                    <div><label class="block text-grey-olive-300 mb-1">Format</label><select name="content_type" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(\App\Models\Content::TYPES as $tp)<option>{{ $tp }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Content Pillar</label><select name="pillar" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">@foreach(array_keys(\App\Models\Content::PILLARS) as $pil)<option>{{ $pil }}</option>@endforeach</select></div>
                <div>
                    <label class="block text-grey-olive-300 mb-1">Hubungkan Konten Tersimpan (Opsional)</label>
                    <select name="content_id" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-2 text-pearl-beige-50">
                        <option value="">Tidak dihubungkan</option>
                        @foreach($savedContents as $sc)<option value="{{ $sc->id }}">{{ $sc->title }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-grey-olive-300 mb-1">Brief Singkat</label><textarea name="brief" rows="2" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 text-pearl-beige-50"></textarea></div>
                <button type="submit" class="w-full rounded-xl bg-spicy-paprika-600 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Tambahkan ke Kalender</button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 overflow-hidden">
            <div class="border-b border-charcoal-brown-800 bg-grey-olive-900 px-5 py-3.5">
                <h3 class="text-sm font-bold text-pearl-beige-50">Daftar Jadwal Publikasi ({{ $calendars->count() }})</h3>
            </div>
            <div class="divide-y divide-charcoal-brown-800/75">
                @forelse($calendars as $cal)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-charcoal-brown-800/40">
                        <div class="flex items-start gap-3.5">
                            <div class="w-16 shrink-0 rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 py-2 text-center">
                                <span class="block text-[10px] font-semibold text-spicy-paprika-400">{{ $cal->planned_date->format('M') }}</span>
                                <span class="block font-mono text-lg font-bold text-pearl-beige-50 leading-tight">{{ $cal->planned_date->format('d') }}</span>
                                <span class="block font-mono text-[10px] text-grey-olive-400">{{ $cal->planned_time ?: '11:30' }}</span>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold text-pearl-beige-300">{{ $cal->platform }} • {{ $cal->content_type }} • {{ $cal->pillar }}</p>
                                <h4 class="text-xs font-bold text-pearl-beige-50 mt-0.5">{{ $cal->title }}</h4>
                                @if($cal->brief)<p class="text-[11px] text-grey-olive-400 mt-0.5">{{ $cal->brief }}</p>@endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('content.calendar.update', $cal) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1 text-[11px] text-pearl-beige-50">
                                    <option value="planned" @selected($cal->status === 'planned')>Terjadwal</option>
                                    <option value="in_progress" @selected($cal->status === 'in_progress')>Produksi</option>
                                    <option value="ready" @selected($cal->status === 'ready')>Siap Tayang</option>
                                    <option value="published" @selected($cal->status === 'published')>Sudah Tayang</option>
                                </select>
                            </form>
                            <form method="POST" action="{{ route('content.calendar.destroy', $cal) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6"><x-empty-state icon="calendar" title="Kalender konten masih kosong" description="Tambahkan jadwal publikasi mingguan di sebelah kiri." /></div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
