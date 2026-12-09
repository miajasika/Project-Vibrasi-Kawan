<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatatanSesiRequest;
use App\Models\Booking;
use App\Models\KategoriMasalah;
use App\Models\RekamKlinis;
use App\Support\RiwayatSesi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CatatanSesiController extends Controller
{
    private const DISK = 'local';

    public function create(Booking $booking): View|RedirectResponse {
        Gate::authorize('create', [RekamKlinis::class, $booking]);

        if ($booking->rekamKlinis) {
            return redirect()->route('psikolog.catatan-sesi.edit', $booking->rekamKlinis);
        }

        return view('psikolog.catatan-sesi.form', $this->dataForm($booking, new RekamKlinis));
    }

    public function store(StoreCatatanSesiRequest $request, Booking $booking): RedirectResponse {
        Gate::authorize('create', [RekamKlinis::class, $booking]);

        if ($booking->rekamKlinis()->exists()) {
            return redirect()->route('psikolog.catatan-sesi.edit', $booking->rekamKlinis)
            ->with('error', 'Catatan untuk sesi ini sudah ada, silakan ubah dari sini');
        }

        $data = $request->validated();
        $path = $request->hasFile('lampiran')
            ? $request->file('lampiran')->store('rekam-klinis', self::DISK)
            : null;

        try {
            DB::transaction(function () use ($request, $booking, $data, $path){
                $rekam = RekamKlinis::create([
                    'booking_id'   => $booking->booking_id,
                    'file'         => $path,
                    'catatan_teks' => $data['catatan_teks'],
                    'is_berisiko'  => $request->boolean('is_berisiko'),
                    'status_rekam' => $data['status_rekam'],
                ]);

                $rekam->kategoriMasalah()->sync($data['kategori_id']);
          });
        } catch(\Throwable $e) {
            report($e);
            if ($path) {
                Storage::disk(self::DISK)->delete($path);
            }
            return back()->withInput()->with('error', 'Catatan sesi gagal disimpan. Tidak ada data yang berubah, silakan coba lagi.');
        }

        return redirect()->route('psikolog.klien.show', $booking->klien_id)
            ->with('success', $data['status_rekam'] === 'final'
                    ? 'Catatan sesi disimpan dan sudah bisa dibaca klien.'
                    : 'Catatan sesi disimpan sebagai draft.');
    }

    public function show(RekamKlinis $rekam): View {
        Gate::authorize('view', $rekam);

        $rekam->load('booking.klien.user', 'booking.jadwalPraktik.psikolog.user', 'kategoriMasalah');
        $booking = $rekam->booking;

        return view('catatan-sesi.show', [
            'rekam'   => $rekam,
            'booking' => $booking,
            'mode'    => 'psikolog',
            'nomor'   => RiwayatSesi::nomor($booking),
            'kembali' => route('psikolog.klien.show', $booking->klien_id),
        ]);
    }

    public function edit(RekamKlinis $rekam): View {
        Gate::authorize('update', $rekam);

        return view('psikolog.catatan-sesi.form', $this->dataForm($rekam->booking, $rekam));
    }

    public function update(StoreCatatanSesiRequest $request, RekamKlinis $rekam): RedirectResponse {
        Gate::authorize('update', $rekam);

        $data = $request->validated();
        $pathLama = $rekam->file;
        $pathBaru = $request->hasFile('lampiran')
            ? $request->file('lampiran')->store('rekam-klinis', self::DISK)
            : null;
        $fileAkhir = $pathBaru ?? ($request->boolean('hapus_lampiran') ? null : $pathLama);

        try {
            DB::transaction(function () use ($request, $rekam, $data, $fileAkhir) {
                $rekam->update([
                    'file'         => $fileAkhir,
                    'catatan_teks' => $data['catatan_teks'],
                    'is_berisiko'  => $request->boolean('is_berisiko'),
                    'status_rekam' => $data['status_rekam'],
                ]);
                $rekam->kategoriMasalah()->sync($data['kategori_id']);
            });
        } catch (\Throwable $e) {
            report($e);
            if ($pathBaru) {
                Storage::disk(self::DISK)->delete($pathBaru);
            }
            return back()->withInput()->with('error', 'Perubahan gagal disimpan. Silakan coba lagi');
        }

        if ($pathLama && $pathLama !== $fileAkhir) {
            Storage::disk(self::DISK)->delete($pathLama);
        }

        return redirect()->route('psikolog.klien.show', $rekam->booking->klien_id)
            ->with('success', 'Catatan sesi berhasil diperbarui');
    }

    private function dataForm(Booking $booking, RekamKlinis $rekam): array {
        $booking->loadMissing('klien.user', 'jadwalPraktik');
        $terpilih = $rekam->exists
            ? $rekam->kategoriMasalah()->pluck('kategori_masalah.kategori_id')->all()
            : [];
        $kategori = KategoriMasalah::where('is_aktif', true)
            ->orWhereIn('kategori_id', $terpilih)
            ->orderBy('nama')
            ->get();
        return [
           'booking'  => $booking,
            'rekam'    => $rekam,
            'kategori' => $kategori,
            'terpilih' => old('kategori_id', $terpilih),
            'nomor'    => RiwayatSesi::nomor($booking),
        ];
    }

}
