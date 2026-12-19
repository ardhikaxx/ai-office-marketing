<x-section-tabs :items="[
    ['label' => 'KPI Mingguan', 'url' => route('kpis.index'), 'icon' => 'trending-up', 'active' => request()->routeIs('kpis.*')],
    ['label' => 'Target & Baseline', 'url' => route('targets.index'), 'icon' => 'target', 'active' => request()->routeIs('targets.*')],
    ['label' => 'Pelanggan & UGC', 'url' => route('customers.index'), 'icon' => 'users', 'active' => request()->routeIs('customers.*')],
    ['label' => 'Pesanan Online', 'url' => route('orders.index'), 'icon' => 'shopping-bag', 'active' => request()->routeIs('orders.*')],
]" />
