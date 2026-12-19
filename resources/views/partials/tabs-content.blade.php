<x-section-tabs :items="[
    ['label' => 'Buat Konten', 'url' => route('content.studio'), 'icon' => 'sparkles', 'active' => request()->routeIs('content.studio*')],
    ['label' => 'Kalender Konten', 'url' => route('content.calendar'), 'icon' => 'calendar-days', 'active' => request()->routeIs('content.calendar*')],
    ['label' => 'Galeri Foto', 'url' => route('media.index'), 'icon' => 'image', 'active' => request()->routeIs('media.*')],
    ['label' => 'Promosi & Loyalitas', 'url' => route('promotions.index'), 'icon' => 'tag', 'active' => request()->routeIs('promotions.*')],
    ['label' => 'Kemitraan', 'url' => route('partnerships.index'), 'icon' => 'handshake', 'active' => request()->routeIs('partnerships.*')],
]" />
