<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Psikolog\SelesaikanSesiRequest;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenyelesaianSesiController extends Controller
{
    public function create(Booking $booking): View|RedirectResponse
    {
        $this->authorizePsikologBooking($booking);

        if ($booking->status !== Booking::STATUS_DITERIMA) {
            return redirect()
                ->route('psikolog.dashboard')
                ->with('error', 'Hanya sesi dengan status diterima yang dapat diselesaikan.');
        }

        $booking->load(['klien.user', 'jadwalPraktik']);

        return view('psikolog.sesi.selesai', compact('booking'));
    }

    public function store(SelesaikanSesiRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorizePsikologBooking($booking);

        if ($booking->status !== Booking::STATUS_DITERIMA) {
            return redirect()
                ->route('psikolog.dashboard')
                ->with('error', 'Status booking tidak valid untuk diselesaikan.');
        }

        $durasiMenit = (int) $request->validated('durasi_menit');
        $jumlahTagihan = (int) round(($durasiMenit / 60) * 175000);

        DB::transaction(function () use ($booking, $durasiMenit, $jumlahTagihan) {
            $lockedBooking = Booking::with('jadwalPraktik')
                ->where('booking_id', $booking->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== Booking::STATUS_DITERIMA) {
                abort(422, 'Sesi ini sudah diproses sebelumnya.');
            }

            $lockedBooking->update([
                'status' => Booking::STATUS_SELESAI,
                'durasi_menit' => $durasiMenit,
                'selesai_at' => now(),
            ]);

            Pembayaran::create([
                'booking_id' => $lockedBooking->booking_id,
                'psikolog_id' => $lockedBooking->jadwalPraktik->psikolog_id,
                'jumlah' => $jumlahTagihan,
                'status_pembayaran' => Pembayaran::STATUS_BELUM_DIBAYAR,
            ]);
        });

        return redirect()
            ->route('psikolog.dashboard')
            ->with('success', 'Sesi konseling selesai. Tagihan sebesar ' . numberToRupiah($jumlahTagihan) . ' berhasil dibuat.');
    }

    private function authorizePsikologBooking(Booking $booking): void
    {
        $psikolog = Auth::user()?->psikolog;
        $booking->loadMissing('jadwalPraktik');

        if (! $psikolog || $booking->jadwalPraktik?->psikolog_id !== $psikolog->psikolog_id) {
            abort(403, 'Anda tidak memiliki akses ke sesi konseling ini.');
        }
    }
}
