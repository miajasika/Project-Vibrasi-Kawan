<?php

namespace App\Support;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Laporan
{
    public static function tren(?int $psikologId = null): array
    {
        $total = self::rekamFinal($psikologId)->count();

        $baris = self::rekamFinal($psikologId)
            ->join('rekam_klinis_kategori as rk', 'rk.rekam_klinis_id', '=', 'r.rekam_klinis_id')
            ->join('kategori_masalah as k', 'k.kategori_id', '=', 'rk.kategori_id')
            ->select('k.nama', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('k.kategori_id', 'k.nama')
            ->orderByDesc('jumlah')
            ->orderBy('k.nama')
            ->get()
            ->map(fn ($row) => (object) [
                'nama'   => $row->nama,
                'jumlah' => (int) $row->jumlah,
                'persen' => $total > 0 ? round($row->jumlah / $total * 100, 1) : 0.0,
            ]);

        return ['total' => $total, 'baris' => $baris];
    }

    public static function rekapPendapatan(?int $psikologId = null): Collection
    {
        return DB::table('pembayaran as p')
            ->join('booking as b', 'b.booking_id', '=', 'p.booking_id')
            ->join('jadwal_praktik as j', 'j.jadwal_id', '=', 'b.jadwal_id')
            ->join('psikolog as ps', 'ps.psikolog_id', '=', 'j.psikolog_id')
            ->join('users as u', 'u.user_id', '=', 'ps.user_id')
            ->where('p.status_pembayaran', 'lunas')
            ->when($psikologId, fn ($q) => $q->where('ps.psikolog_id', $psikologId))
            ->select('ps.psikolog_id', 'u.name', DB::raw('COUNT(*) as jumlah_sesi'), DB::raw('SUM(p.jumlah) as total'))
            ->groupBy('ps.psikolog_id', 'u.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => (object) [
                'psikolog_id' => (int) $row->psikolog_id,
                'name'        => $row->name,
                'jumlah_sesi' => (int) $row->jumlah_sesi,
                'total'       => (int) $row->total,
            ]);
    }

    private static function rekamFinal(?int $psikologId): Builder
    {
        return DB::table('rekam_klinis as r')
            ->join('booking as b', 'b.booking_id', '=', 'r.booking_id')
            ->join('jadwal_praktik as j', 'j.jadwal_id', '=', 'b.jadwal_id')
            ->where('r.status_rekam', 'final')
            ->when($psikologId, fn ($q) => $q->where('j.psikolog_id', $psikologId));
    }

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
