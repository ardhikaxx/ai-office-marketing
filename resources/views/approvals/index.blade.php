@extends('layouts.app')

@section('title', 'Approval Center')

@section('content')
    <x-page-header
        title="Approval Center — Pusat Persetujuan Pemilik Usaha"
        subtitle="Semua publikasi konten, promosi, perubahan anggaran, broadcast WhatsApp, dan strategi AI wajib disetujui Anda di sini. Meminta revisi akan langsung dikirim kembali ke AI Agent."
    />

    <!-- Filter Tabs -->
    <div class="mb-5 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('approvals.index') }}" class="rounded-xl border px-3.5 py-2 font-semibold {{ $statusFilter === 'all' ? 'border-blue-500 bg-blue-600/20 text-white' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">Semua ({{ $counts->sum() }})</a>
        <a href="{{ route('approvals.index', ['status' => 'pending']) }}" class="rounded-xl border px-3.5 py-2 font-semibold {{ $statusFilter === 'pending' ? 'border-amber-500 bg-amber-500/20 text-amber-200' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">Menunggu ({{ $counts['pending'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'revision_requested']) }}" class="rounded-xl border px-3.5 py-2 font-semibold {{ $statusFilter === 'revision_requested' ? 'border-violet-500 bg-violet-500/20 text-violet-200' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">Direvisi AI ({{ $counts['revision_requested'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'approved']) }}" class="rounded-xl border px-3.5 py-2 font-semibold {{ $statusFilter === 'approved' ? 'border-emerald-500 bg-emerald-500/20 text-emerald-200' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">Disetujui ({{ $counts['approved'] ?? 0 }})</a>
        <a href="{{ route('approvals.index', ['status' => 'rejected']) }}" class="rounded-xl border px-3.5 py-2 font-semibold {{ $statusFilter === 'rejected' ? 'border-rose-500 bg-rose-500/20 text-rose-200' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">Ditolak ({{ $counts['rejected'] ?? 0 }})</a>
    </div>

    <div class="space-y-4">
        @forelse($approvals as $app)
            <div class="rounded-2xl border border-[#243253] bg-[#11182C] p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$app->status" />
                            <span class="rounded bg-[#18233D] px-2 py-0.5 text-[10px] font-semibold text-blue-300">{{ strtoupper(str_replace('_', ' ', $app->type)) }}</span>
                            @if($app->aiAgent)
                                <span class="text-xs text-slate-400">Oleh <strong class="text-white">{{ $app->aiAgent->name }}</strong> ({{ $app->division?->short_name }})</span>
                            @endif
                            <span class="text-[11px] text-slate-500">• {{ $app->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="mt-1.5 text-base font-bold text-white">{{ $app->title }}</h2>
                        @if($app->summary)<p class="mt-0.5 text-xs text-slate-400">{{ $app->summary }}</p>@endif
                    </div>
                </div>

                <div class="rounded-xl border border-[#1E2B48] bg-[#0D1426] p-4 text-xs text-slate-200 whitespace-pre-line leading-relaxed max-h-72 overflow-y-auto">{{ $app->payload_content }}</div>

                @if($app->review_notes)
                    <div class="mt-3 rounded-xl border border-blue-500/25 bg-blue-500/5 px-3.5 py-2 text-xs text-slate-300">
                        <strong class="text-blue-300">Catatan Peninjauan ({{ $app->reviewer?->name ?? 'Pemilik' }}):</strong> {{ $app->review_notes }}
                    </div>
                @endif

                @if(in_array($app->status, ['pending', 'revision_requested'], true))
                    <div class="mt-4 pt-4 border-t border-[#1E2B48] grid grid-cols-1 lg:grid-cols-3 gap-3 text-xs">
                        <!-- Approve + Optional Cross-Division Coordination -->
                        <form method="POST" action="{{ route('approvals.approve', $app) }}" class="rounded-xl border border-emerald-500/30 bg-emerald-500/5 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" placeholder="Catatan persetujuan (opsional)" class="w-full rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                            <label class="flex items-center gap-1.5 text-[11px] text-emerald-200">
                                <input type="checkbox" name="spawn_tasks" value="1" @checked(! empty(($app->metadata ?? [])['spawn_coordination_tasks'])) class="rounded border-[#243253] bg-[#0D1426] text-emerald-600">
                                Buat tugas koordinasi lintas divisi otomatis
                            </label>
                            <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2 font-semibold text-white hover:bg-emerald-500 cursor-pointer">
                                ✓ Approve (Setujui)
                            </button>
                        </form>

                        <!-- Request Revision (Sends back to AI Agent!) -->
                        <form method="POST" action="{{ route('approvals.revision', $app) }}" class="rounded-xl border border-violet-500/30 bg-violet-500/5 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" required placeholder="Tuliskan catatan revisi untuk AI Agent..." class="w-full rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                            <p class="text-[10px] text-violet-300">AI Agent akan langsung merevisi draf sesuai catatan Anda.</p>
                            <button type="submit" class="w-full rounded-lg bg-violet-600 py-2 font-semibold text-white hover:bg-violet-500 cursor-pointer">
                                ↻ Request Revision ke AI
                            </button>
                        </form>

                        <!-- Reject -->
                        <form method="POST" action="{{ route('approvals.reject', $app) }}" class="rounded-xl border border-rose-500/30 bg-rose-500/5 p-3 space-y-2">
                            @csrf
                            <input type="text" name="review_notes" required placeholder="Alasan penolakan..." class="w-full rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1.5 text-white">
                            <p class="text-[10px] text-rose-300">Usulan tidak akan dijalankan.</p>
                            <button type="submit" class="w-full rounded-lg bg-rose-600 py-2 font-semibold text-white hover:bg-rose-500 cursor-pointer">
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
