@php
    $role = auth()->user()->role->nama ?? 'klien';
    $menuKlien = [
        ['route' => 'klien.dashboard', 'active' => 'klien.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid'],
        ['route' => 'klien.cari-psikolog.index', 'active' => 'klien.cari-psikolog.*', 'label' => 'Cari Psikolog', 'icon' => 'bi-search'],
        ['route' => 'klien.riwayat-konseling.index', 'active' => 'klien.riwayat-konseling.*', 'label' => 'Riwayat Konseling', 'icon' => 'bi-clock-history'],
        ['route' => 'klien.pembayaran.index', 'active' => 'klien.pembayaran.*', 'label' => 'Pembayaran', 'icon' => 'bi-credit-card'],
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
                            <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $item['icon'] }}"></i><p>{{ $item['label'] }}</p>
                            </a>
                        </li>
                    @endforeach
                @elseif ($role === 'psikolog')
                    <li class="nav-item"><a href="{{ route('psikolog.dashboard') }}" class="nav-link {{ request()->routeIs('psikolog.dashboard') ? 'active' : '' }}"><i class="nav-icon bi bi-grid"></i><p>Dashboard</p></a></li>
                    <li class="nav-item">
                        <a href="{{ route('psikolog.pembayaran.index') }}" class="nav-link {{ request()->routeIs('psikolog.pembayaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-wallet2"></i><p>Pembayaran</p>
                        </a>
                    </li>
                @else
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="nav-icon bi bi-grid"></i><p>Dashboard</p></a></li>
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
