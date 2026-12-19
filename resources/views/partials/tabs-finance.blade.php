<x-section-tabs :items="[
    ['label' => 'Anggaran', 'url' => route('budgets.index'), 'icon' => 'wallet', 'active' => request()->routeIs('budgets.*')],
    ['label' => 'Pengeluaran', 'url' => route('expenses.index'), 'icon' => 'receipt', 'active' => request()->routeIs('expenses.*')],
    ['label' => 'Laporan (PDF & Excel)', 'url' => route('reports.index'), 'icon' => 'file-bar-chart', 'active' => request()->routeIs('reports.*')],
]" />
