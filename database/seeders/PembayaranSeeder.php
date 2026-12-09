<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\JadwalPraktik;
use App\Models\Klien;
use App\Models\Pembayaran;
use App\Models\Psikolog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $tarifPerJam = defined(Pembayaran::class . '::TARIF_PER_JAM')
            ? Pembayaran::TARIF_PER_JAM
            : 175000;

        $dummyPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        Storage::put('bukti-pembayaran/dummy-lunas.png', $dummyPng);
        Storage::put('bukti-pembayaran/dummy-menunggu.png', $dummyPng);
        Storage::put('bukti-pembayaran/dummy-ditolak.png', $dummyPng);

        $klien = Klien::first();
        $psikolog = Psikolog::first();

        if ($klien && $psikolog) {
            foreach ([10, 14] as $hariLalu) {
                $tanggal = today()->subDays($hariLalu)->toDateString();

                $jadwal = JadwalPraktik::firstOrCreate(
                    [
                        'psikolog_id' => $psikolog->psikolog_id,
                        'tanggal' => $tanggal,
                        'jam_mulai' => '13:00:00',
                    ],
                    [
                        'jam_selesai' => '14:00:00',
                        'status' => 'terbooking',
                    ]
                );

                Booking::firstOrCreate(
                    ['jadwal_id' => $jadwal->jadwal_id],
                    [
                        'klien_id' => $klien->klien_id,
                        'mode' => 'offline',
                        'lokasi' => 'Ruang Konseling A',
                        'status' => 'selesai',
                        'durasi_menit' => 60,
                        'selesai_at' => now()->subDays($hariLalu),
                    ]
                );
            }
        }

        $bookingSelesai = Booking::with('jadwalPraktik')
            ->where('status', 'selesai')
            ->orderBy('booking_id')
            ->take(4)
            ->get();

        if ($bookingSelesai->isEmpty()) {
            return;
        }

        $skenario = [
            [
                'status_pembayaran' => 'lunas',
                'bukti_pembayaran' => 'bukti-pembayaran/dummy-lunas.png',
                'alasan_penolakan' => null,
                'verified' => true,
            ],
            [
                'status_pembayaran' => 'menunggu_verifikasi',
                'bukti_pembayaran' => 'bukti-pembayaran/dummy-menunggu.png',
                'alasan_penolakan' => null,
                'verified' => false,
            ],
            [
                'status_pembayaran' => 'belum_dibayar',
                'bukti_pembayaran' => null,
                'alasan_penolakan' => null,
                'verified' => false,
            ],
            [
                'status_pembayaran' => 'ditolak',
                'bukti_pembayaran' => 'bukti-pembayaran/dummy-ditolak.png',
                'alasan_penolakan' => 'Nominal transfer pada bukti pembayaran belum sesuai total tagihan.',
                'verified' => true,
            ],
        ];

        foreach ($bookingSelesai as $index => $booking) {
            if (! isset($skenario[$index])) {
                break;
            }

            $data = $skenario[$index];
            $durasi = $booking->durasi_menit ?? 60;
            $jumlah = (int) round(($durasi / 60) * $tarifPerJam);
            $psikologId = $booking->jadwalPraktik?->psikolog_id;

            Pembayaran::updateOrCreate(
                ['booking_id' => $booking->booking_id],
                [
                    'jumlah' => $jumlah,
                    'status_pembayaran' => $data['status_pembayaran'],
                    'bukti_pembayaran' => $data['bukti_pembayaran'],
                    'alasan_penolakan' => $data['alasan_penolakan'],
                    'diverifikasi_oleh' => $data['verified'] ? $psikologId : null,
                    'diverifikasi_at' => $data['verified'] ? now()->subHours(2) : null,
                ]
            );
        }
    }
}
