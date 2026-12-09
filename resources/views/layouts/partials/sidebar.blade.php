@php
    $role = auth()->user()->role->nama ?? 'klien';
   $menuKlien = [
    ['route' => 'klien.dashboard', 'url' => route('klien.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
    ['route' => 'klien.cari-psikolog.index', 'url' => route('klien.cari-psikolog.index'), 'label' => 'Cari Psikolog', 'icon' => 'bi-search'],
    ['route' => 'klien.catatan-sesi.index', 'url' => route('klien.catatan-sesi.index'), 'label' => 'Catatan Sesi', 'icon' => 'bi-journal-text'],
    ['route' => 'klien.riwayat-konseling.index', 'url' => route('klien.riwayat-konseling.index'), 'label' => 'Riwayat Konseling', 'icon' => 'bi-clock-history'],
];
    $menuPsikolog = [
        ['route' => 'psikolog.dashboard', 'url' => route('psikolog.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => null, 'url' => '#', 'label' => 'Atur Jadwal', 'icon' => 'bi-calendar-plus'],
        ['route' => null, 'url' => '#', 'label' => 'Klien Saya', 'icon' => 'bi-people'],
        ['route' => null, 'url' => '#', 'label' => 'Pembayaran', 'icon' => 'bi-credit-card'],
        ['route' => 'laporan.*', 'url' => route('laporan.index'), 'label' => 'Laporan', 'icon' => 'bi-bar-chart-line'],
    ];
    $menuAdmin = [
        ['route' => 'admin.dashboard', 'url' => route('admin.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => null, 'url' => '#', 'label' => 'Kelola Psikolog', 'icon' => 'bi-person-badge'],
        ['route' => null, 'url' => '#', 'label' => 'Kelola Klien', 'icon' => 'bi-people'],
        ['route' => null, 'url' => '#', 'label' => 'Kategori Masalah', 'icon' => 'bi-tags'],
        ['route' => 'laporan.*', 'url' => route('laporan.index'), 'label' => 'Laporan', 'icon' => 'bi-bar-chart-line'],
    ];
@endphp
<aside class="app-sidebar vk-sidebar" data-bs-theme="light">
    <div class="sidebar-brand">
        <a href="{{ $role === 'admin' ? route('admin.dashboard') : ($role === 'psikolog' ? route('psikolog.dashboard') : route('klien.dashboard')) }}" class="brand-link vk-brand">
            <span class="vk-logo"><img src="{{ asset('assets/VIBRASI KAWAN LOGO.png') }}" alt="Logo Vibrasi Kawan" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"></span>
            <span class="brand-text">Vibrasi Kawan</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-3">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                @if ($role === 'klien')
                    @foreach ($menuKlien as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['route'] && request()->routeIs($item['route']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @elseif ($role === 'psikolog')
                    @foreach ($menuPsikolog as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['route'] && request()->routeIs($item['route']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @else
                    @foreach ($menuAdmin as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['route'] && request()->routeIs($item['route']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @endif
            </ul>
        </nav>
    </div>
    <div class="vk-sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="nav-link vk-logout" type="submit"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></button>
        </form>
    </div>
</aside>
