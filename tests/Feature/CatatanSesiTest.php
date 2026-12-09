<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\RekamKlinis;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\KategoriMasalah;

class CatatanSesiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User {
        return User::where('email', $email)->firstOrFail();
    }

    private function bookingBolehDicatat(): Booking {
        return Booking::where('status', 'diterima')->orderBy('booking_id')->firstOrFail();
    }

    private function payload(array $override = []): array {
        return array_merge([
            'catatan_teks' => 'Ringkasan sesi dan tugas mandiri untuk klien',
            'status_rekam' => 'final',
            'kategori_id' => KategoriMasalah::orderBy('kategori_id')->limit(2)->pluck('kategori_id')->all(),
        ], $override);
    }

    public function test_psikolog_menyimpan_catatan_dengan_dua_kategori(): void {
        $booking = $this->bookingBolehDicatat();

        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->post(route('psikolog.catatan-sesi.store', $booking), $this->payload())
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $rekam = RekamKlinis::where('booking_id', $booking->booking_id)->firstOrFail();
        $this->assertCount(2, $rekam->kategoriMasalah);
    }

    public function test_kategori_wajib_diisi(): void
    {
        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->post(route('psikolog.catatan-sesi.store', $this->bookingBolehDicatat()), $this->payload(['kategori_id' => []]))
            ->assertSessionHasErrors('kategori_id');
    }

    public function test_transaksi_rollback_bila_gagal():void {
        $sebelum = RekamKlinis::count();
        $pivotSebelum = DB::table('rekam_klinis_kategori')->count();

        RekamKlinis::saved(fn ()=> throw new \RuntimeException('boom'));

        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->post(route('psikolog.catatan-sesi.store', $this->bookingBolehDicatat()), $this->payload())
            ->assertSessionHas('error');

        $this->assertSame($sebelum, RekamKlinis::count());
        $this->assertSame($pivotSebelum, DB::table('rekam_klinis_kategori')->count());
    }

    public function test_admin_tidak_bisa_membuka_catatan_dan_lampiran(): void {
        $rekam = RekamKlinis::firstOrFail();
        $admin = $this->user('admin@vibrasikawan.test');

        $this->actingAs($admin)->get(route('psikolog.catatan-sesi.show', $rekam))->assertForbidden();
        $this->actingAs($admin)->get(route('klien.catatan-sesi.show', $rekam))->assertForbidden();
        $this->actingAs($admin)->get(route('catatan-sesi.lampiran', $rekam))->assertForbidden();
    }

    public function test_klien_lain_tidak_bisa_membuka_catatan(): void
    {
        $rekam = RekamKlinis::firstOrFail();

        $this->actingAs($this->user('klien2@vibrasikawan.test'))
            ->get(route('klien.catatan-sesi.show', $rekam))
            ->assertForbidden();
    }

    public function test_klien_pemilik_bisa_membaca_final_tapi_tidak_draft(): void
    {
        $rekam = RekamKlinis::firstOrFail();
        $klien = $this->user('klien@vibrasikawan.test');

        $this->actingAs($klien)->get(route('klien.catatan-sesi.show', $rekam))->assertOk();

        $rekam->update(['status_rekam' => 'draft']);
        $this->actingAs($klien)->get(route('klien.catatan-sesi.show', $rekam))->assertForbidden();
    }

    public function test_klien_tidak_bisa_membuka_area_psikolog(): void
    {
        $this->actingAs($this->user('klien@vibrasikawan.test'))
            ->get(route('psikolog.klien.index'))
            ->assertForbidden();
    }

    public function test_lampiran_disimpan_private_dan_bisa_diunduh_klien(): void
    {
        Storage::fake('local');
        $booking = $this->bookingBolehDicatat();

        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->post(route('psikolog.catatan-sesi.store', $booking), $this->payload([
                'lampiran' => UploadedFile::fake()->create('worksheet.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasNoErrors();

        $rekam = RekamKlinis::where('booking_id', $booking->booking_id)->firstOrFail();
        $this->assertNotNull($rekam->file);
        $this->assertTrue(Storage::disk('local')->exists($rekam->file));

        $this->actingAs($this->user('klien@vibrasikawan.test'))
            ->get(route('catatan-sesi.lampiran', $rekam))
            ->assertOk();
    }

    public function test_sesi_di_masa_depan_belum_bisa_dicatat(): void {
        $besok = Booking::where('status', 'diterima')->orderBy('booking_id')->skip(1)->firstOrFail();
        $this->actingAs($this->user('psikolog@vibrasikawan.test'))
            ->get(route('psikolog.catatan-sesi.create', $besok))
            ->assertForbidden();
    }

    private function psikologLain(): User {
        $asli = $this->user('psikolog@vibrasikawan.test');
        $user = $asli->replicate();
        $user->save();

        $profil = $asli->psikolog->replicate();
        $profil->user_id = $user->user_id;
        $profil->save();

        return $user->fresh();
    }

    public function test_psikolog_lain_tidak_bisa_mengakses_catatan_dan_klien_bukan_miliknya(): void
    {
        $rekam = RekamKlinis::firstOrFail();
        $lain = $this->psikologLain();

        $this->actingAs($lain)->get(route('psikolog.catatan-sesi.show', $rekam))->assertForbidden();
        $this->actingAs($lain)->get(route('psikolog.catatan-sesi.edit', $rekam))->assertForbidden();
        $this->actingAs($lain)->get(route('psikolog.catatan-sesi.update', $rekam), $this->payload())->assertForbidden();
        $this->actingAs($lain)->get(route('catatan-sesi.lampiran', $rekam))->assertForbidden();
        $this->actingAs($lain)->get(route('psikolog.klien.show', $rekam->booking->klien_id))->assertForbidden();
    }

    public function test_psikolog_lain_tidak_bisa_membuat_catatan_untuk_booking_orang_lain(): void
    {
        $booking = $this->bookingBolehDicatat();
        $lain = $this->psikologLain();

        $this->actingAs($lain)->get(route('psikolog.catatan-sesi.create', $booking))->assertForbidden();
        $this->actingAs($lain)->get(route('psikolog.catatan-sesi.store', $booking), $this->payload())->assertForbidden();

         $this->assertDatabaseMissing('rekam_klinis', ['booking_id' => $booking->booking_id]);
    }
}
