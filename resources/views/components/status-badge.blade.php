@props(['status', 'label' => null])

@php
    $map = [
        'available' => ['Available', 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', 'bg-emerald-400'],
        'working' => ['Working', 'bg-amber-500/15 text-amber-300 border-amber-500/30', 'bg-amber-400 animate-pulse'],
        'waiting_approval' => ['Waiting for Approval', 'bg-violet-500/15 text-violet-300 border-violet-500/30', 'bg-violet-400'],
        'offline' => ['Offline', 'bg-slate-500/15 text-slate-400 border-slate-500/30', 'bg-slate-400'],
        'selesai' => ['Selesai', 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', 'bg-emerald-400'],
        'proses' => ['Proses', 'bg-blue-500/15 text-blue-300 border-blue-500/30', 'bg-blue-400'],
        'terkendala' => ['Terkendala', 'bg-rose-500/15 text-rose-300 border-rose-500/30', 'bg-rose-400'],
        'belum_mulai' => ['Belum Mulai', 'bg-slate-500/15 text-slate-300 border-slate-500/30', 'bg-slate-400'],
        'pending' => ['Menunggu Persetujuan', 'bg-amber-500/15 text-amber-300 border-amber-500/30', 'bg-amber-400'],
        'approved' => ['Disetujui', 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', 'bg-emerald-400'],
        'rejected' => ['Ditolak', 'bg-rose-500/15 text-rose-300 border-rose-500/30', 'bg-rose-400'],
        'revision_requested' => ['Perlu Revisi', 'bg-violet-500/15 text-violet-300 border-violet-500/30', 'bg-violet-400'],
        'draft' => ['Draft', 'bg-slate-500/15 text-slate-300 border-slate-500/30', 'bg-slate-400'],
        'review' => ['Review', 'bg-amber-500/15 text-amber-300 border-amber-500/30', 'bg-amber-400'],
        'published' => ['Published', 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', 'bg-emerald-400'],
        'active' => ['Aktif', 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', 'bg-emerald-400'],
        'ended' => ['Berakhir', 'bg-slate-500/15 text-slate-400 border-slate-500/30', 'bg-slate-400'],
    ];
    [$defaultLabel, $classes, $dot] = $map[$status] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'bg-slate-500/15 text-slate-300 border-slate-500/30', 'bg-slate-400'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $label ?? $defaultLabel }}
</span>
