<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\JadwalPraktik;
use App\Http\Requests\BookingRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
class BookingController extends Controller
{
    private const LOKASI_KAMPUS = 'Inkubator Bisnis Universitas Airlangga';

    public function store(BookingRequest $request)
    {
        $request->validated();

        $klien = Auth::user()->klien;

        try {
            DB::transaction(function () use ($request, $klien) {
                $jadwal = JadwalPraktik::where('jadwal_id', $request->jadwal_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $masihTersedia = JadwalPraktik::tersedia()
                    ->where('jadwal_id', $jadwal->jadwal_id)
                    ->exists();

                if (! $masihTersedia) {
                    throw ValidationException::withMessages([
                        'jadwal_id' => 'Slot yang dipilih sudah tidak tersedia. Silakan pilih slot lain.',
                    ]);
                }

                $lokasi = null;
                if ($request->mode === 'offline') {
                    $lokasi = $jadwal->tanggal->isWeekend() ? $request->lokasi : self::LOKASI_KAMPUS;
                }

                Booking::create([
                    'klien_id'      => $klien->klien_id,
                    'jadwal_id'     => $jadwal->jadwal_id,
                    'mode'          => $request->mode,
                    'lokasi'        => $lokasi,
                    'catatan_klien' => $request->catatan_klien,
                    'status'        => Booking::STATUS_MENUNGGU_VERIFIKASI,
                ]);

                $jadwal->update(['status' => 'terbooking']);
            });
        } catch (QueryException $e) {
            return back()->withInput()->withErrors([
                'jadwal_id' => 'Slot baru saja telah dipesan oleh klien lain. Silakan pilih slot yang berbeda.']);
        }

        return redirect()
            ->route('klien.dashboard')
            ->with('success', 'Booking terkirim! Menunggu konfirmasi dari psikolog.');
    }
}
