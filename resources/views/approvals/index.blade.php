@extends('layouts.app')

@section('title', 'Approval Center')

@section('content')
    <x-page-header
        title="Approval Center — Pusat Persetujuan Pemilik Usaha"
        subtitle="Semua publikasi konten, promosi, perubahan anggaran, broadcast WhatsApp, dan strategi AI wajib disetujui Anda di sini. Meminta revisi akan langsung dikirim kembali ke AI Agent."
    />

    <!-- Filter Tabs -->
    <div class="mb-5 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('approvals.index') }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ $statusFilter === 'all' ? 'border-spicy-paprika-500 bg-spicy-paprika-500/20 text-pearl-beige-50' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Semua ({{ $counts->sum() }})</a>
        <a href="{{ route('approvals.index', ['status' => 'pending']) }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ $statusFilter === 'pending' ? 'border-pearl-beige-400 bg-pearl-beige-500/20 text-pearl-beige-100' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Menunggu ({{ $counts['pending'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'revision_requested']) }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ $statusFilter === 'revision_requested' ? 'border-dark-khaki-400 bg-dark-khaki-500/20 text-dark-khaki-100' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Direvisi AI ({{ $counts['revision_requested'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'approved']) }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ $statusFilter === 'approved' ? 'border-emerald-500 bg-emerald-500/20 text-emerald-200' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Disetujui ({{ $counts['approved'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'rejected']) }}" class="rounded-xl border px-3.5 py-2 font-semibold transition {{ $statusFilter === 'rejected' ? 'border-rose-500 bg-rose-500/20 text-rose-200' : 'border-charcoal-brown-800 bg-charcoal-brown-900 text-grey-olive-300 hover:text-pearl-beige-50' }}">Ditolak ({{ $counts['rejected'] ?? 0 }})</a>
    </div>

    <div class="space-y-4">
        @forelse($approvals as $app)
            <div class="rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$app->status" />
                            <span class="rounded bg-charcoal-brown-800 px-2 py-0.5 text-[10px] font-semibold text-spicy-paprika-300">{{ strtoupper(str_replace('_', ' ', $app->type)) }}</span>
                            @if($app->aiAgent)
                                <span class="text-xs text-grey-olive-400">Oleh <strong class="text-pearl-beige-50">{{ $app->aiAgent->name }}</strong> ({{ $app->division?->short_name }})</span>
                            @endif
                            <span class="text-[11px] text-grey-olive-500">• {{ $app->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="mt-1.5 text-base font-bold text-pearl-beige-50">{{ $app->title }}</h2>
                        @if($app->summary)<p class="mt-0.5 text-xs text-grey-olive-400">{{ $app->summary }}</p>@endif
                    </div>
                </div>

                <div class="rounded-xl border border-charcoal-brown-800/80 bg-charcoal-brown-950 p-4 text-xs text-charcoal-brown-200 whitespace-pre-line leading-relaxed max-h-72 overflow-y-auto">{{ $app->payload_content }}</div>

                @if($app->review_notes)
                    <div class="mt-3 rounded-xl border border-spicy-paprika-500/30 bg-spicy-paprika-500/8 px-3.5 py-2 text-xs text-grey-olive-300">
                        <strong class="text-spicy-paprika-300">Catatan Peninjauan ({{ $app->reviewer?->name ?? 'Pemilik' }}):</strong> {{ $app->review_notes }}
                    </div>
                @endif

                @if(in_array($app->status, ['pending', 'revision_requested'], true))
                    <div class="mt-4 pt-4 border-t border-charcoal-brown-800/75 grid grid-cols-1 lg:grid-cols-3 gap-3 text-xs">
                        <!-- Approve + Optional Cross-Division Coordination -->
                        <form method="POST" action="{{ route('approvals.approve', $app) }}" class="rounded-xl border border-emerald-500/30 bg-emerald-500/5 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" placeholder="Catatan persetujuan (opsional)" class="w-full rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50 placeholder-grey-olive-500">
                            <label class="flex items-center gap-1.5 text-[11px] text-emerald-200">
                                <input type="checkbox" name="spawn_tasks" value="1" @checked(! empty(($app->metadata ?? [])['spawn_coordination_tasks'])) class="rounded border-charcoal-brown-700 bg-charcoal-brown-950 text-emerald-600">
                                Buat tugas koordinasi lintas divisi otomatis
                            </label>
                            <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2 font-semibold text-white hover:bg-emerald-500 cursor-pointer transition">
                                ✓ Approve (Setujui)
                            </button>
                        </form>

                        <!-- Request Revision (Sends back to AI Agent!) -->
                        <form method="POST" action="{{ route('approvals.revision', $app) }}" class="rounded-xl border border-dark-khaki-500/35 bg-dark-khaki-900/60 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" required placeholder="Tuliskan catatan revisi untuk AI Agent..." class="w-full rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50 placeholder-grey-olive-500">
                            <p class="text-[10px] text-dark-khaki-300">AI Agent akan langsung merevisi draf sesuai catatan Anda.</p>
                            <button type="submit" class="w-full rounded-lg border border-dark-khaki-500/40 bg-dark-khaki-700 py-2 font-semibold text-pearl-beige-50 hover:bg-dark-khaki-600 cursor-pointer transition">
                                ↻ Request Revision ke AI
                            </button>
                        </form>

                        <!-- Reject -->
                        <form method="POST" action="{{ route('approvals.reject', $app) }}" class="rounded-xl border border-rose-500/30 bg-rose-500/5 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" required placeholder="Alasan penolakan..." class="w-full rounded-lg border border-charcoal-brown-800 bg-charcoal-brown-950 px-2.5 py-1.5 text-pearl-beige-50 placeholder-grey-olive-500">
                            <p class="text-[10px] text-rose-300">Usulan tidak akan dijalankan.</p>
                            <button type="submit" class="w-full rounded-lg bg-rose-600 py-2 font-semibold text-white hover:bg-rose-500 cursor-pointer transition">
                                ✕ Reject (Tolak)
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <x-empty-state icon="shield-check" title="Tidak ada item persetujuan" description="Usulan dari AI Agent terkait konten, promosi, anggaran, atau broadcast akan tampil di sini." />
        @endforelse
    </div>
@endsection
