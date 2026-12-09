<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\JadwalPraktik;
use App\Models\RekamKlinis;
use App\Support\RiwayatSesi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CatatanSesiController extends Controller
{
    public function index(): View {
        $klien = Auth::user()->klien;
        $sesi = Booking::with(['jadwalPraktik.psikolog.user', 'rekamKlinis.kategoriMasalah'])
            ->where('klien_id', $klien->klien_id)
            ->whereHas('rekamKlinis', fn($q) => $q->where('status_rekam', 'final'))
            ->orderByDesc(JadwalPraktik::select('tanggal')->whereColumn('jadwal_praktik.jadwal_id', 'booking.jadwal_id'))
            ->paginate(10);
        return view('klien.catatan-sesi.index', compact('sesi'));
    }

    public function show(RekamKlinis $rekam): View {
        Gate::authorize('view', $rekam);
        $rekam->load('booking.klien.user', 'booking.jadwalPraktik.psikolog.user', 'kategoriMasalah');
        $booking = $rekam->booking;
        return view('catatan-sesi.show', [
            'rekam' => $rekam,
            'booking' => $booking,
            'mode' => 'klien',
            'nomor' => RiwayatSesi::nomor($booking),
            'kembali' => route('klien.catatan-sesi.index'),
        ]);
    }
}
