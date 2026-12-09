<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Http\Requests\TolakBookingRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KonfirmasiBookingController extends Controller
{
    public function terima(Request $request, Booking $booking)
    {
        $this->pastikanMilik($booking);

        $validator = Validator::make($request->all(), [
            'link_meet' => ['nullable', 'url', 'max:255'],
        ], [
            'link_meet.url' => 'Tautan Google Meet harus berupa URL yang valid (diawali https://).',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $berhasil = DB::transaction(function () use ($booking, $request) {
            $b = Booking::where('booking_id', $booking->booking_id)->lockForUpdate()->firstOrFail();

            if ($b->status !== Booking::STATUS_MENUNGGU_VERIFIKASI) {
                return false;
            }

            $b->update([
                'status'      => Booking::STATUS_DITERIMA,
                'link_meet'   => $b->mode === 'online' ? $request->link_meet : null,
                'diproses_at' => now(),
            ]);

            return true;
        });

        return $berhasil
            ? back()->with('success', 'Booking diterima.')
            : back()->with('error', 'Booking ini sudah diproses sebelumnya.');
    }

    public function tolak(TolakBookingRequest $request, Booking $booking)
    {
        $this->pastikanMilik($booking);

        $berhasil = DB::transaction(function () use ($booking, $request) {
            $b = Booking::where('booking_id', $booking->booking_id)->lockForUpdate()->firstOrFail();

            if ($b->status !== Booking::STATUS_MENUNGGU_VERIFIKASI) {
                return false;
            }

            $b->update([
                'status'           => Booking::STATUS_DITOLAK,
                'alasan_penolakan' => $request->alasan_penolakan,
                'diproses_at'      => now(),
            ]);

            $b->jadwalPraktik->update(['status' => 'ditutup']);

            return true;
        });

        return $berhasil
            ? back()->with('success', 'Booking ditolak. Slot jam tersebut ditutup; buat slot baru di Atur Jadwal bila ingin membukanya lagi.')
            : back()->with('error', 'Booking ini sudah diproses sebelumnya.');
    }

    private function pastikanMilik(Booking $booking): void
    {
        abort_unless(
            $booking->jadwalPraktik?->psikolog_id === Auth::user()->psikolog->psikolog_id,
            403
        );
    }
}
