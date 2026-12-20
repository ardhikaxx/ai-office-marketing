@props(['status', 'label' => null])

@php
    $map = [
        'available' => ['Available', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'bg-emerald-400'],
        'working' => ['Working', 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35', 'bg-pearl-beige-300 animate-pulse'],
        'waiting_approval' => ['Waiting for Approval', 'bg-dark-khaki-500/20 text-dark-khaki-200 border-dark-khaki-400/40', 'bg-dark-khaki-300'],
        'offline' => ['Offline', 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30', 'bg-grey-olive-400'],
        'selesai' => ['Selesai', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'bg-emerald-400'],
        'proses' => ['Proses', 'bg-spicy-paprika-500/15 text-spicy-paprika-300 border-spicy-paprika-500/35', 'bg-spicy-paprika-400'],
        'terkendala' => ['Terkendala', 'bg-rose-500/15 text-rose-300 border-rose-500/35', 'bg-rose-400'],
        'belum_mulai' => ['Belum Mulai', 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30', 'bg-grey-olive-400'],
        'pending' => ['Menunggu Persetujuan', 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35', 'bg-pearl-beige-300'],
        'approved' => ['Disetujui', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'bg-emerald-400'],
        'rejected' => ['Ditolak', 'bg-rose-500/15 text-rose-300 border-rose-500/35', 'bg-rose-400'],
        'revision_requested' => ['Perlu Revisi', 'bg-dark-khaki-500/20 text-dark-khaki-200 border-dark-khaki-400/40', 'bg-dark-khaki-300'],
        'draft' => ['Draft', 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30', 'bg-grey-olive-400'],
        'review' => ['Review', 'bg-pearl-beige-500/15 text-pearl-beige-200 border-pearl-beige-400/35', 'bg-pearl-beige-300'],
        'published' => ['Published', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'bg-emerald-400'],
        'active' => ['Aktif', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'bg-emerald-400'],
        'ended' => ['Berakhir', 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30', 'bg-grey-olive-400'],
    ];
    [$defaultLabel, $classes, $dot] = $map[$status] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'bg-grey-olive-500/15 text-grey-olive-300 border-grey-olive-500/30', 'bg-grey-olive-400'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $label ?? $defaultLabel }}
</span>
