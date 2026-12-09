<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Http\Requests\Klien\UploadBuktiPembayaranRequest;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $klienId = Auth::user()->klien->klien_id;
        $status = $request->query('status');

        $query = Pembayaran::with(['booking.jadwalPraktik.psikolog.user'])
            ->whereHas('booking', fn ($q) => $q->where('klien_id', $klienId))
            ->latest('created_at');

        if ($status && in_array($status, [
            Pembayaran::STATUS_BELUM_DIBAYAR,
            Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            Pembayaran::STATUS_LUNAS,
            Pembayaran::STATUS_DITOLAK,
        ], true)) {
            $query->where('status_pembayaran', $status);
        }

        $pembayaran = $query->paginate(10)->withQueryString();

        return view('klien.pembayaran.index', compact('pembayaran', 'status'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $this->pastikanMilikKlien($pembayaran);
        $pembayaran->load(['booking.jadwalPraktik.psikolog.user', 'verifikator.user']);

        return view('klien.pembayaran.show', compact('pembayaran'));
    }

    public function uploadBukti(UploadBuktiPembayaranRequest $request, Pembayaran $pembayaran)
    {
        $this->pastikanMilikKlien($pembayaran);

        if (! in_array($pembayaran->status_pembayaran, [
            Pembayaran::STATUS_BELUM_DIBAYAR,
            Pembayaran::STATUS_DITOLAK,
        ], true)) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk status tagihan saat ini.');
        }

        if ($pembayaran->bukti_pembayaran && Storage::disk('local')->exists($pembayaran->bukti_pembayaran)) {
            Storage::disk('local')->delete($pembayaran->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'local');

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            'alasan_penolakan' => null,
            'diverifikasi_oleh' => null,
            'diverifikasi_at' => null,
        ]);

        return redirect()
            ->route('klien.pembayaran.show', $pembayaran)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi psikolog.');
    }

    public function bukti(Pembayaran $pembayaran)
    {
        $pembayaran->loadMissing('booking.jadwalPraktik');
        $user = Auth::user();

        $isPemilikKlien = $user->klien && $pembayaran->booking?->klien_id === $user->klien->klien_id;
        $isPsikologTerkait = $user->psikolog && $pembayaran->booking?->jadwalPraktik?->psikolog_id === $user->psikolog->psikolog_id;

        abort_if(! $isPemilikKlien && ! $isPsikologTerkait, 403, 'Anda tidak memiliki akses ke bukti pembayaran ini.');

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        if (! $pembayaran->bukti_pembayaran || ! $disk->exists($pembayaran->bukti_pembayaran)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return $disk->response($pembayaran->bukti_pembayaran);
    }

    private function pastikanMilikKlien(Pembayaran $pembayaran): void
    {
        $klienId = Auth::user()->klien->klien_id;
        abort_if($pembayaran->booking?->klien_id !== $klienId, 403, 'Anda tidak memiliki akses ke tagihan ini.');
    }
}
