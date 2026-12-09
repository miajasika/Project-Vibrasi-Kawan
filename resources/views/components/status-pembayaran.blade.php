@props(['status'])

@if ($status === \App\Models\Pembayaran::STATUS_BELUM_DIBAYAR)
    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Belum Dibayar</span>
@elseif ($status === \App\Models\Pembayaran::STATUS_MENUNGGU_VERIFIKASI)
    <span class="vk-status-wait">Menunggu Verifikasi</span>
@elseif ($status === \App\Models\Pembayaran::STATUS_LUNAS)
    <span class="vk-status-done">Lunas</span>
@else
    <span class="badge bg-danger rounded-pill px-3 py-2">Ditolak</span>
@endif
