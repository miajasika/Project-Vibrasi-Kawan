@extends('layouts.guest')

@section('title', 'Konseling yang Mudah Diakses')

@section('content')
<header class="vk-public-nav">
    <a class="vk-brand" href="{{ url('/') }}">
        <span class="vk-logo overflow-hidden bg-transparent">
            <img src="{{ asset('assets/VIBRASI KAWAN LOGO.png') }}" alt="Logo Vibrasi Kawan" class="w-100 h-100 object-fit-cover">
        </span>
        <span>Vibrasi Kawan</span>
    </a>
    <nav class="vk-public-links">
        <a href="#tentang">Tentang Kami</a>
        <a href="#psikolog">Teman Psikolog</a>
    </nav>
    <div class="vk-nav-actions">
        @auth
            @php
                $dashboardRoute = match (true) {
                    auth()->user()->role && auth()->user()->hasRole('admin') => route('admin.dashboard'),
                    auth()->user()->role && auth()->user()->hasRole('psikolog') => route('psikolog.dashboard'),
                    default => route('klien.dashboard'),
                };
            @endphp
            <a class="vk-btn vk-btn-primary" href="{{ $dashboardRoute }}">Dashboard</a>
        @else
            <a class="vk-btn vk-btn-soft" href="{{ route('login') }}">Masuk</a><a class="vk-btn vk-btn-primary" href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>

<main class="vk-landing">
    <section class="vk-hero">
        <span class="vk-eyebrow"><i class="bi bi-heart"></i> Sahabat Sehat Mentalmu</span>
        <h1>Konseling yang Mudah Diakses, Kapan<br class="desktop-only"> Pun Kamu Butuh</h1>
        <p>Menghubungkan kamu dengan psikolog profesional dan berlisensi terpercaya untuk sesi<br class="desktop-only"> konseling online maupun tatap muka secara aman, nyaman, dan fleksibel.</p>
        <div class="vk-hero-actions">
            <a class="vk-btn vk-btn-primary vk-btn-large" href="{{ route('register') }}">Daftar Sekarang <i class="bi bi-arrow-right"></i></a>
            <a class="vk-btn vk-btn-white vk-btn-large" href="{{ route('login') }}">Masuk</a>
        </div>
        <div class="vk-trust-row">
            <span><i class="bi bi-shield-check"></i> 100% Rahasia & Aman</span><b>•</b>
            <span><i class="bi bi-person-check"></i> Psikolog Berlisensi S.Psi / M.Psi</span><b>•</b>
            <span><i class="bi bi-calendar-week"></i> Sesi Fleksibel Online/Offline</span>
        </div>
    </section>

    <section class="vk-about" id="tentang">
        <div class="vk-about-copy">
            <span class="vk-eyebrow vk-eyebrow-pale"><i class="bi bi-flower1"></i> Pemahaman Bersama</span>
            <h2>Apa itu Konseling?</h2>
            <p>Konseling adalah ruang aman dan rahasia bersama profesional kesehatan mental untuk membantu kamu memahami diri, mengatasi kecemasan, mengurai dinamika emosi, serta menemukan solusi terbaik atas tantangan hidup yang sedang dihadapi tanpa rasa dihakimi.</p>
            <div class="vk-benefits">
                <article><i class="bi bi-lock"></i><strong>Ruang Aman</strong><small>Semua cerita terjaga kode etik profesi.</small></article>
                <article><i class="bi bi-emoji-smile"></i><strong>Tanpa Dihakimi</strong><small>Didengarkan dengan penuh empati murni.</small></article>
                <article><i class="bi bi-signpost-split"></i><strong>Terarah</strong><small>Langkah konkret pemulihan terukur.</small></article>
            </div>
        </div>
        <div class="vk-about-image">
            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85" alt="Ruang konseling yang nyaman">
            <span><i class="bi bi-leaf"></i> Sesi hening & terpercaya</span>
        </div>
    </section>

    <section class="vk-psychologists" id="psikolog">
        @php
            $isKlien = auth()->check() && auth()->user()->role && auth()->user()->hasRole('klien');
            $isStaff = auth()->check() && auth()->user()->role && auth()->user()->hasRole('admin', 'psikolog');
        @endphp
        <div class="vk-section-heading">
            <div>
                <h2>Psikolog Kami</h2>
                <p>Temukan mitra dialog berlisensi yang sesuai dengan kebutuhan hatimu</p>
            </div>
            @if (! $isStaff)
                <a href="{{ $isKlien ? route('klien.cari-psikolog.index') : route('register') }}">Lihat semua <i class="bi bi-arrow-right"></i></a>
            @endif
        </div>
        <div class="vk-psychologist-grid">
            @forelse ($psikologs as $psikolog)
                <article class="vk-psychologist-card">
                    <span class="vk-avatar" style="overflow: hidden;">
                        @if ($psikolog->foto)
                            <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="{{ $psikolog->user->name ?? 'Psikolog' }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="bi bi-person"></i>
                        @endif
                    </span>
                    <div>
                        <strong>{{ $psikolog->user->name ?? '-' }}</strong>
                        <small>{{ $psikolog->spesialisasi }}</small>
                        <small><i class="bi bi-patch-check"></i> SIPP: {{ $psikolog->no_sipp }}</small>
                    </div>
                    @if (! $isStaff)
                        <a class="vk-btn vk-btn-primary vk-btn-book" href="{{ $isKlien ? route('klien.cari-psikolog.show', $psikolog) : route('register') }}">
                            Booking <i class="bi bi-calendar-plus"></i>
                        </a>
                    @endif
                </article>
            @empty
                <p class="text-muted">Belum ada psikolog aktif yang tersedia saat ini.</p>
            @endforelse
        </div>
    </section>
</main>
@endsection
