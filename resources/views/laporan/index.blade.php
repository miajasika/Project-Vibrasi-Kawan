@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● LAPORAN</span>
        <h1>Laporan</h1>
    </div>
</div>

<section class="vk-panel mb-3">
    <div class="vk-panel-heading">
        <div>
            <h2>Tren Masalah Klien</h2>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $untukAdmin ? 'Gabungan semua psikolog, hanya angka (isi catatan tidak ditampilkan).' : 'Dari klien Anda.' }}
                Hanya catatan berstatus final. Satu catatan bisa punya lebih dari satu kategori.
            </p>
        </div>
        <span class="vk-count-pill">{{ $tren['total'] }} catatan final</span>
    </div>

    @if ($tren['baris']->isEmpty())
        <div class="vk-empty-state">
            <i class="bi bi-bar-chart"></i>
            <h3>Belum ada data</h3>
            <p>Tren muncul setelah ada catatan sesi yang difinalkan.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table vk-table align-middle">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>% dari catatan final</th>
                        <th style="width:35%"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tren['baris'] as $row)
                        <tr>
                            <td><strong>{{ $row->nama }}</strong></td>
                            <td>{{ $row->jumlah }}</td>
                            <td>{{ number_format($row->persen, 1, ',', '.') }}%</td>
                            <td>
                                <div class="progress" style="height:10px" role="progressbar"
                                     aria-valuenow="{{ $row->persen }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: {{ $row->persen }}%; background-color: var(--vk-primary)"></div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Rekap Pendapatan</h2>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $untukAdmin ? 'Per psikolog.' : 'Pendapatan Anda.' }} Hanya pembayaran berstatus lunas.
            </p>
        </div>
        @if ($pendapatan !== null)
            <span class="vk-count-pill">Rp {{ number_format($pendapatan->sum('total'), 0, ',', '.') }}</span>
        @endif
    </div>

    @if ($pendapatan === null)
        <div class="vk-empty-state">
            <i class="bi bi-cash-coin"></i>
            <h3>Belum tersedia</h3>
            <p>Rekap aktif setelah fitur Pembayaran digabung.</p>
        </div>
    @elseif ($pendapatan->isEmpty())
        <div class="vk-empty-state">
            <i class="bi bi-cash-coin"></i>
            <h3>Belum ada pembayaran lunas</h3>
            <p>Rekap muncul setelah ada pembayaran yang diverifikasi.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table vk-table align-middle">
                <thead>
                    <tr>
                        <th>Psikolog</th>
                        <th>Sesi lunas</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendapatan as $row)
                        <tr>
                            <td><strong>{{ $row->name }}</strong></td>
                            <td>{{ $row->jumlah_sesi }}</td>
                            <td class="text-end">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
