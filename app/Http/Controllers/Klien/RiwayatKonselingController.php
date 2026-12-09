<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatKonselingController extends Controller
{
    private const STATUS = ['menunggu_verifikasi', 'diterima', 'ditolak', 'selesai'];

    public function index(Request $request): View
    {
        $klien  = Auth::user()->klien;
        $status = $request->query('status');
        $cari   = trim((string) $request->query('q', ''));

        $riwayatKonseling = Booking::with('jadwalPraktik.psikolog.user', 'pembayaran')
            ->where('klien_id', $klien->klien_id)
            ->when(
                in_array($status, self::STATUS, true),
                fn($q) => $q->where('status', $status)
            )
            ->when(
                $cari !== '',
                fn($q) => $q->whereHas(
                    'jadwalPraktik.psikolog.user',
                    fn($u) => $u->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($cari) . '%'])
                )
            )
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('klien.riwayat.index', [
            'riwayatKonseling' => $riwayatKonseling,
            'status'           => $status,
            'cari'             => $cari,
            'daftarStatus'     => self::STATUS,
        ]);
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->klien_id === Auth::user()->klien->klien_id, 403);

        $booking->load('jadwalPraktik.psikolog.user', 'pembayaran');
        $rekam = null;

        return view('klien.riwayat.show', compact('booking', 'rekam'));
    }
}
