<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Psikolog\VerifikasiPembayaranRequest;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $psikologId = Auth::user()->psikolog->psikolog_id;
        $status = $request->query('status');

        $baseQuery = Pembayaran::whereHas('booking.jadwalPraktik', fn ($q) => $q->where('psikolog_id', $psikologId));

        $ringkasan = [
            'semua' => (clone $baseQuery)->count(),
            'menunggu_verifikasi' => (clone $baseQuery)->where('status_pembayaran', Pembayaran::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'lunas' => (clone $baseQuery)->where('status_pembayaran', Pembayaran::STATUS_LUNAS)->count(),
            'belum_dibayar' => (clone $baseQuery)->where('status_pembayaran', Pembayaran::STATUS_BELUM_DIBAYAR)->count(),
            'ditolak' => (clone $baseQuery)->where('status_pembayaran', Pembayaran::STATUS_DITOLAK)->count(),
        ];

        $query = (clone $baseQuery)
            ->with(['booking.klien.user', 'booking.jadwalPraktik'])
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

        return view('psikolog.pembayaran.index', compact('pembayaran', 'ringkasan', 'status'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $this->pastikanMilikPsikolog($pembayaran);
        $pembayaran->load(['booking.klien.user', 'booking.jadwalPraktik', 'verifikator.user']);

        return view('psikolog.pembayaran.show', compact('pembayaran'));
    }

    public function verifikasi(VerifikasiPembayaranRequest $request, Pembayaran $pembayaran)
    {
        $this->pastikanMilikPsikolog($pembayaran);

        $psikologId = Auth::user()->psikolog->psikolog_id;
        $isSetuju = $request->validated('aksi') === 'setujui';
        $alasanPenolakan = $isSetuju ? null : $request->validated('alasan_penolakan');

        $berhasil = DB::transaction(function () use ($pembayaran, $psikologId, $isSetuju, $alasanPenolakan) {
            $lockedPembayaran = Pembayaran::where('pembayaran_id', $pembayaran->pembayaran_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPembayaran->status_pembayaran !== Pembayaran::STATUS_MENUNGGU_VERIFIKASI) {
                return false;
            }

            $lockedPembayaran->update([
                'status_pembayaran' => $isSetuju ? Pembayaran::STATUS_LUNAS : Pembayaran::STATUS_DITOLAK,
                'alasan_penolakan' => $alasanPenolakan,
                'diverifikasi_oleh' => $psikologId,
                'diverifikasi_at' => now(),
            ]);

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', 'Hanya pembayaran berstatus menunggu verifikasi yang dapat diproses.');
        }

        $pesan = $isSetuju
            ? 'Pembayaran berhasil diverifikasi dan dinyatakan lunas.'
            : 'Bukti pembayaran ditolak. Klien dapat mengunggah ulang bukti yang valid.';

        return redirect()
            ->route('psikolog.pembayaran.show', $pembayaran)
            ->with('success', $pesan);
    }

    private function pastikanMilikPsikolog(Pembayaran $pembayaran): void
    {
        $psikologId = Auth::user()->psikolog->psikolog_id;
        abort_if($pembayaran->booking?->jadwalPraktik?->psikolog_id !== $psikologId, 403, 'Anda tidak memiliki akses ke pembayaran ini.');
    }
}
