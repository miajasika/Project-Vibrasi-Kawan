<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\KategoriMasalah;
use App\Models\RekamKlinis;
use App\Models\User;
use App\Support\Laporan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();


        DB::table('rekam_klinis_kategori')->delete();
        DB::table('rekam_klinis')->delete();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function psikologLain(): User
    {
        $asli = $this->user('psikolog@vibrasikawan.test');

        $user = $asli->replicate();
        $user->email = 'psikolog-lain@vibrasikawan.test';
        $user->save();

        $profil = $asli->psikolog->replicate();
        $profil->user_id = $user->user_id;
        $profil->save();

        return $user->fresh();
    }

    /** @return Booking[] */
    private function tigaBooking(): array
    {
        $booking = Booking::orderBy('booking_id')->limit(3)->get();
        $this->assertCount(3, $booking, 'Seeder harus punya minimal 3 booking');

        return $booking->all();
    }

    /** @return KategoriMasalah[] */
    private function tigaKategori(): array
    {
        return KategoriMasalah::orderBy('kategori_id')->limit(3)->get()->all();
    }

    private function buatRekam(Booking $booking, string $status, array $kategoriIds, string $teks = 'catatan biasa'): void
    {
        $rekam = RekamKlinis::create([
            'booking_id'   => $booking->booking_id,
            'catatan_teks' => $teks,
            'is_berisiko'  => false,
            'status_rekam' => $status,
        ]);
        $rekam->kategoriMasalah()->sync($kategoriIds);
    }

    public function test_tren_hanya_menghitung_catatan_final(): void
    {
        [$a, $b, $c] = $this->tigaBooking();
        [$k1, $k2, $k3] = $this->tigaKategori();

        $this->buatRekam($a, 'final', [$k1->kategori_id, $k2->kategori_id]);
        $this->buatRekam($b, 'final', [$k1->kategori_id]);
        $this->buatRekam($c, 'draft', [$k3->kategori_id]);

        $hasil = Laporan::tren(); // agregat (admin)
        $baris = $hasil['baris']->keyBy('nama');

        $this->assertSame(2, $hasil['total']);
        $this->assertSame(2, $baris[$k1->nama]->jumlah);
        $this->assertSame(100.0, $baris[$k1->nama]->persen);
        $this->assertSame(1, $baris[$k2->nama]->jumlah);
        $this->assertSame(50.0, $baris[$k2->nama]->persen);
        $this->assertFalse($baris->has($k3->nama), 'Catatan draft tidak boleh ikut dihitung');
    }

    public function test_tren_terfilter_per_psikolog(): void
    {
        [$a, $b] = $this->tigaBooking();
        [$k1, $k2] = $this->tigaKategori();

        $asli = $this->user('psikolog@vibrasikawan.test')->psikolog;
        $lain = $this->psikologLain()->psikolog;

        DB::table('jadwal_praktik')->where('jadwal_id', $a->jadwal_id)->update(['psikolog_id' => $asli->psikolog_id]);
        DB::table('jadwal_praktik')->where('jadwal_id', $b->jadwal_id)->update(['psikolog_id' => $lain->psikolog_id]);

        $this->buatRekam($a, 'final', [$k1->kategori_id, $k2->kategori_id]);
        $this->buatRekam($b, 'final', [$k1->kategori_id]);

        $milikAsli = Laporan::tren($asli->psikolog_id);
        $this->assertSame(1, $milikAsli['total']);
        $this->assertCount(2, $milikAsli['baris']);

        $milikLain = Laporan::tren($lain->psikolog_id);
        $this->assertSame(1, $milikLain['total']);
        $this->assertCount(1, $milikLain['baris']);
        $this->assertSame($k1->nama, $milikLain['baris']->first()->nama);
    }

    public function test_admin_melihat_agregat_tanpa_isi_catatan_dan_klien_ditolak(): void
    {
        [$a] = $this->tigaBooking();
        [$k1] = $this->tigaKategori();
        $this->buatRekam($a, 'final', [$k1->kategori_id], 'RAHASIA-ISI-CATATAN');

        $this->actingAs($this->user('admin@vibrasikawan.test'))
            ->get(route('laporan.index'))
            ->assertOk()
            ->assertSee($k1->nama)
            ->assertDontSee('RAHASIA-ISI-CATATAN');

        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->get(route('laporan.index'))
            ->assertOk();

        $this->actingAs($this->user('klien@vibrasikawan.test'))
            ->get(route('laporan.index'))
            ->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('laporan.index'))->assertRedirect();
    }

    public function test_rekap_pendapatan_hanya_menghitung_pembayaran_lunas(): void
    {
        if (! Schema::hasTable('pembayaran')) {
            $this->markTestSkipped('Tabel pembayaran (T4, Ratna) belum ada.');
        }

        [$a, $b, $c] = $this->tigaBooking();
        $asli = $this->user('psikolog@vibrasikawan.test')->psikolog;

        DB::table('jadwal_praktik')
            ->whereIn('jadwal_id', [$a->jadwal_id, $b->jadwal_id, $c->jadwal_id])
            ->update(['psikolog_id' => $asli->psikolog_id]);

        DB::table('pembayaran')->delete();
        foreach ([[$a, 175000, 'lunas'], [$b, 87500, 'lunas'], [$c, 175000, 'ditolak']] as [$booking, $jumlah, $status]) {
            DB::table('pembayaran')->insert([
                'booking_id'        => $booking->booking_id,
                'jumlah'            => $jumlah,
                'status_pembayaran' => $status,
            ]);
        }

        $baris = Laporan::rekapPendapatan()->firstWhere('psikolog_id', $asli->psikolog_id);

        $this->assertSame(2, $baris->jumlah_sesi);
        $this->assertSame(262500, $baris->total);
    }
}
