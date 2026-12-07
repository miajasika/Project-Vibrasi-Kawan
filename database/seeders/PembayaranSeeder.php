<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $bookingSelesai = Booking::with('jadwalPraktik')
            ->where('status', 'selesai')
            ->orderBy('booking_id')
            ->take(2)
            ->get();

        if ($bookingSelesai->isEmpty()) {
            return;
        }

        $bookingPertama = $bookingSelesai->get(0);
        if ($bookingPertama) {
            $durasi1 = $bookingPertama->durasi_menit ?? 60;
            $jumlah1 = (int) round(($durasi1 / 60) * 175000);
            $psikologId1 = $bookingPertama->jadwalPraktik?->psikolog_id;

            Pembayaran::updateOrCreate(
                ['booking_id' => $bookingPertama->booking_id],
                [
                    'jumlah'            => $jumlah1,
                    'status_pembayaran' => 'lunas',
                    'bukti_pembayaran'  => 'bukti_pembayaran/dummy-lunas.jpg',
                    'alasan_penolakan'  => null,
                    'diverifikasi_oleh' => $psikologId1,
                    'diverifikasi_at'   => now()->subHours(2),
                ]
            );
        }

        $bookingKedua = $bookingSelesai->get(1);
        if ($bookingKedua) {
            $durasi2 = $bookingKedua->durasi_menit ?? 60;
            $jumlah2 = (int) round(($durasi2 / 60) * 175000);

            Pembayaran::updateOrCreate(
                ['booking_id' => $bookingKedua->booking_id],
                [
                    'jumlah'            => $jumlah2,
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'bukti_pembayaran'  => 'bukti_pembayaran/dummy-menunggu.jpg',
                    'alasan_penolakan'  => null,
                    'diverifikasi_oleh' => null,
                    'diverifikasi_at'   => null,
                ]

            );


        }
    }



}
