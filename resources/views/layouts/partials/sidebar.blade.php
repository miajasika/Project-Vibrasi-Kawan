@php
$role = auth()->user()?->role?->nama ?? 'klien';
    $menuKlien = [
        ['route' => 'klien.dashboard', 'active' => 'klien.dashboard', 'url' => route('klien.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => 'klien.cari-psikolog.index', 'active' => 'klien.cari-psikolog.*', 'url' => route('klien.cari-psikolog.index'), 'label' => 'Cari Psikolog', 'icon' => 'bi-search'],
        ['route' => 'klien.catatan-sesi.index', 'active' => 'klien.catatan-sesi.*', 'url' => route('klien.catatan-sesi.index'), 'label' => 'Catatan Sesi', 'icon' => 'bi-journal-text'],
        ['route' => 'klien.riwayat-konseling.index', 'active' => 'klien.riwayat-konseling.*', 'url' => route('klien.riwayat-konseling.index'), 'label' => 'Riwayat Konseling', 'icon' => 'bi-clock-history'],
        ['route' => 'klien.pembayaran.index', 'active' => 'klien.pembayaran.*', 'url' => route('klien.pembayaran.index'), 'label' => 'Pembayaran', 'icon' => 'bi-credit-card'],
    ];
    $menuPsikolog = [
        ['route' => 'psikolog.dashboard', 'active' => 'psikolog.dashboard', 'url' => route('psikolog.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => 'psikolog.jadwal.index', 'active' => 'psikolog.jadwal.*', 'url' => route('psikolog.jadwal.index'), 'label' => 'Atur Jadwal', 'icon' => 'bi-calendar-plus'],
        ['route' => 'psikolog.klien.index', 'active' => 'psikolog.klien.*', 'url' => route('psikolog.klien.index'), 'label' => 'Klien Saya', 'icon' => 'bi-people'],
        ['route' => 'psikolog.pembayaran.index', 'active' => 'psikolog.pembayaran.*', 'url' => route('psikolog.pembayaran.index'), 'label' => 'Pembayaran', 'icon' => 'bi-wallet2'],
        ['route' => 'laporan.index', 'active' => 'laporan.*', 'url' => route('laporan.index'), 'label' => 'Laporan', 'icon' => 'bi-bar-chart-line'],
    ];
    $menuAdmin = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'url' => route('admin.dashboard'), 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => 'admin.psikolog.index', 'active' => 'admin.psikolog.*', 'url' => route('admin.psikolog.index'), 'label' => 'Kelola Psikolog', 'icon' => 'bi-person-badge'],
        ['route' => 'admin.klien.index', 'active' => 'admin.klien.*', 'url' => route('admin.klien.index'), 'label' => 'Kelola Klien', 'icon' => 'bi-people'],
        ['route' => 'admin.kategori-masalah.index', 'active' => 'admin.kategori-masalah.*', 'url' => route('admin.kategori-masalah.index'), 'label' => 'Kategori Masalah', 'icon' => 'bi-tags'],
        ['route' => 'laporan.index', 'active' => 'laporan.*', 'url' => route('laporan.index'), 'label' => 'Laporan', 'icon' => 'bi-bar-chart-line'],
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
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['active'] && request()->routeIs($item['active']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @elseif ($role === 'psikolog')
                    @foreach ($menuPsikolog as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['active'] && request()->routeIs($item['active']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @else
                    @foreach ($menuAdmin as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="nav-link {{ $item['active'] && request()->routeIs($item['active']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @endif
            </ul>
        </nav>
    </div>
</aside>
