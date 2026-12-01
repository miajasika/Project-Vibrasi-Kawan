<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KategoriMasalah;

class KategoriMasalahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Stres Akademik',
            'Kecemasan',
            'Depresi',
            'Relationship',
            'Pernikahan',
            'Trauma',
            'Gangguan Tidur',
            'Burnout',
            'Inner Child',
            'Perundungan',
        ];
        foreach ($kategori as $nama) {
            KategoriMasalah::firstOrCreate(['nama' => $nama], ['is_aktif' => true]);
        }

        $this->call(KategoriMasalahSeeder::class);
    }
}
