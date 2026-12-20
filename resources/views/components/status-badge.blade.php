@props(['status', 'label' => null])

@php
    $map = [
        'available' => ['Aktif', 'bg-emerald-500/12 text-emerald-300 border-emerald-500/25', 'bg-emerald-400'],
        'working' => ['Bekerja', 'bg-pearl-beige-500/12 text-pearl-beige-200 border-pearl-beige-400/30', 'bg-pearl-beige-300 animate-pulse'],
        'waiting_approval' => ['Perlu Tinjau', 'bg-dark-khaki-500/15 text-dark-khaki-200 border-dark-khaki-400/35', 'bg-dark-khaki-300'],
        'offline' => ['Offline', 'bg-grey-olive-500/12 text-grey-olive-300 border-grey-olive-500/25', 'bg-grey-olive-400'],
        'selesai' => ['Selesai', 'bg-emerald-500/12 text-emerald-300 border-emerald-500/25', 'bg-emerald-400'],
        'proses' => ['Proses', 'bg-spicy-paprika-500/12 text-spicy-paprika-300 border-spicy-paprika-500/30', 'bg-spicy-paprika-400'],
        'terkendala' => ['Terkendala', 'bg-rose-500/12 text-rose-300 border-rose-500/30', 'bg-rose-400'],
        'belum_mulai' => ['Belum Mulai', 'bg-grey-olive-500/12 text-grey-olive-300 border-grey-olive-500/25', 'bg-grey-olive-400'],
        'pending' => ['Menunggu', 'bg-pearl-beige-500/12 text-pearl-beige-200 border-pearl-beige-400/30', 'bg-pearl-beige-300'],
        'approved' => ['Disetujui', 'bg-emerald-500/12 text-emerald-300 border-emerald-500/25', 'bg-emerald-400'],
        'rejected' => ['Ditolak', 'bg-rose-500/12 text-rose-300 border-rose-500/30', 'bg-rose-400'],
        'revision_requested' => ['Revisi', 'bg-dark-khaki-500/15 text-dark-khaki-200 border-dark-khaki-400/35', 'bg-dark-khaki-300'],
        'draft' => ['Draft', 'bg-grey-olive-500/12 text-grey-olive-300 border-grey-olive-500/25', 'bg-grey-olive-400'],
        'review' => ['Review', 'bg-pearl-beige-500/12 text-pearl-beige-200 border-pearl-beige-400/30', 'bg-pearl-beige-300'],
        'published' => ['Tayang', 'bg-emerald-500/12 text-emerald-300 border-emerald-500/25', 'bg-emerald-400'],
        'active' => ['Aktif', 'bg-emerald-500/12 text-emerald-300 border-emerald-500/25', 'bg-emerald-400'],
        'ended' => ['Berakhir', 'bg-grey-olive-500/12 text-grey-olive-300 border-grey-olive-500/25', 'bg-grey-olive-400'],
    ];
    [$defaultLabel, $classes, $dot] = $map[$status] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'bg-grey-olive-500/12 text-grey-olive-300 border-grey-olive-500/25', 'bg-grey-olive-400'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap shrink-0 rounded-full border px-2 py-0.5 text-[11px] font-medium {$classes}"]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dot }}"></span>
    {{ $label ?? $defaultLabel }}
</span>
