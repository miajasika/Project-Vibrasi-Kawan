<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\KategoriMasalah;
use App\Models\RekamKlinis;
use Illuminate\Support\Facades\DB;

class RekamKlinisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = KategoriMasalah::pluck('kategori_id', 'nama');

        $contoh = [
            [
                'catatan' => 'Klien menceritakan tekanan mengerjakan tugas akhir dan sulit tidur. Disepakati teknik napas 4-7-8 sebelum tidur dan jurnal harian',
                'kategori' => ['Stres Akademik', 'Kecemasan'],
                'berisiko' => false,
            ],
            [
                'catatan' => 'Klien melaporkan kecemasan meningkat menjelang presentasi. Latihan grounding 5-4-3-2-1 dan PR menulis pemicu kecemasan',
                'kategori' => ['Kecemasan', 'Gangguan Tidur'],
                'berisiko' => true,
            ],
        ];

        $selesai = Booking::where('status', Booking::STATUS_SELESAI)->orderBy('booking_id')->get();

        foreach ($selesai as $i => $booking) {
            $d = $contoh[$i] ?? null;
            if (! $d) {
                break;
            }

            DB::transaction(function () use ($booking, $d, $kategori) {
                $rekam = RekamKlinis::firstOrCreate(
                    ['booking_id' => $booking->booking_id],
                    [
                        'catatan_teks' => $d['catatan'],
                        'is_berisiko' => $d['berisiko'],
                        'status_rekam' => 'final',
                    ]
                );
                $rekam->kategoriMasalah()->sync(collect($d['kategori'])->map(fn ($n) => $kategori[$n])->all());
            });
        }
    }
}
