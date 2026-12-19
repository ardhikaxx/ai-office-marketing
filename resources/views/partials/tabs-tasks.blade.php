<x-section-tabs :items="[
    ['label' => 'Daftar Tugas (93)', 'url' => route('tasks.index'), 'icon' => 'check-square', 'active' => request()->routeIs('tasks.index', 'tasks.show')],
    ['label' => '✨ Hasil Kerja AI', 'url' => route('ai-results.index'), 'icon' => 'sparkles', 'active' => request()->routeIs('ai-results.*')],
    ['label' => 'Papan Kanban', 'url' => route('tasks.board'), 'icon' => 'kanban', 'active' => request()->routeIs('tasks.board')],
    ['label' => 'Timeline 12 Minggu', 'url' => route('timeline.index'), 'icon' => 'calendar-range', 'active' => request()->routeIs('timeline.*')],
]" />
