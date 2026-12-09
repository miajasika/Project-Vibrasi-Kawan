{{-- Tombol Terima / Tolak untuk satu booking yang menunggu verifikasi.
     Pemakaian: @include('psikolog.partials.aksi-booking', ['booking' => $booking]) --}}
@php
    $idB = $booking->booking_id;
    $namaKlien = $booking->klien?->user?->name ?? 'Klien';
@endphp

<span class="d-flex align-items-center gap-2">
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#terima-{{ $idB }}">
        <i class="bi bi-check-lg"></i> Terima
    </button>
    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolak-{{ $idB }}">
        <i class="bi bi-x-lg"></i> Tolak
    </button>
</span>

{{-- Modal terima --}}
<div class="modal fade" id="terima-{{ $idB }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('psikolog.booking.terima', $booking) }}" class="modal-content border-0 rounded-4">
            @csrf
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Terima Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Terima booking dari <strong>{{ $namaKlien }}</strong> ({{ ucfirst($booking->mode) }})?</p>

                @if ($booking->mode === 'online')
                    <div class="vk-field">
                        <label for="link_meet_{{ $idB }}">Tautan Google Meet (opsional)</label>
                        <div class="vk-input-wrap">
                            <i class="bi bi-camera-video"></i>
                            <input type="url" name="link_meet" id="link_meet_{{ $idB }}" placeholder="https://meet.google.com/...">
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-2">Lokasi: {{ $booking->lokasi ?? '-' }}</p>
                @endif

                @if ($booking->catatan_klien)
                    <p class="text-muted mb-0"><strong>Catatan klien:</strong> {{ $booking->catatan_klien }}</p>
                @endif
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="vk-btn vk-btn-soft" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success">Ya, terima</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal tolak --}}
<div class="modal fade" id="tolak-{{ $idB }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('psikolog.booking.tolak', $booking) }}" class="modal-content border-0 rounded-4">
            @csrf
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tolak Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Tolak booking dari <strong>{{ $namaKlien }}</strong>? Slot jam ini akan <strong>ditutup</strong>.</p>
                <div class="vk-field">
                    <label for="alasan_{{ $idB }}">Alasan penolakan</label>
                    <textarea name="alasan_penolakan" id="alasan_{{ $idB }}" rows="3" class="form-control" required minlength="5" maxlength="500" placeholder="Contoh: Saya berhalangan pada jam tersebut."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="vk-btn vk-btn-soft" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">Tolak booking</button>
            </div>
        </form>
    </div>
</div>
