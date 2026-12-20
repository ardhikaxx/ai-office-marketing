<x-section-tabs :items="[
    ['label' => 'Tim AI', 'url' => route('agents.index'), 'icon' => 'bot', 'active' => request()->routeIs('agents.index')],
    ['label' => 'Denah 2D', 'url' => route('office.2d'), 'icon' => 'map', 'active' => request()->routeIs('office.2d')],
    ['label' => 'Kantor 3D', 'url' => route('office.index'), 'icon' => 'box', 'active' => request()->routeIs('office.index')],
]" />
