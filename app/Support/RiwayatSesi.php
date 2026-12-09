<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RiwayatSesi {
    public static function untuk(int $psikologId, int $klienId): Collection {
        return Booking::query()
            ->join('jadwal_praktik as j', 'j.jadwal_id', '=', 'booking.jadwal_id')
            ->where('j.psikolog_id', $psikologId)
            ->where('booking.klien_id', $klienId)
            ->whereIn('booking.status', [Booking::STATUS_DITERIMA, Booking::STATUS_SELESAI])
            ->orderBy('j.tanggal')->orderBy('j.jam_mulai')
            ->select('booking.*')
            ->with(['jadwalPraktik', 'rekamKlinis.kategoriMasalah'])
            ->get()
            ->values()
            ->each(function (Booking $b, int $i) {
                $b->nomor_sesi = $i + 1;
            });
    }

    public static function nomor(Booking $booking): int {
        $sesi = self::untuk($booking->jadwalPraktik->psikolog_id, $booking->klien_id);
        $idx = $sesi->search(fn (Booking $b) => (int) $b->booking_id === (int) $booking->booking_id);

        return $idx === false ? 0 : $idx + 1;
    }

    public static function tanggal(Booking $b, string $format = 'l, d M Y'): string {
        return Carbon::parse($b->jadwalPraktik->tanggal)->locale('id')->translatedFormat($format);
    }

    public static function jam(Booking $b): string {
        $j = $b->jadwalPraktik;
        return substr($j->jam_mulai, 0, 5) . ' - ' . substr($j->jam_selesai, 0, 5) . ' WIB';
    }

    public static function durasi(Booking $b): int {
        if ($b->durasi_menit) {
            return (int) $b->durasi_menit;
        }
        $j = $b->jadwalPraktik;
        return (int) abs(Carbon::parse($j->jam_mulai)->diffInMinutes(Carbon::parse($j->jam_selesai)));
    }

    public static function mode(Booking $b): string {
        return $b->mode === 'online'
            ? 'Online'
            : 'Offline' . ($b->lokasi ? " ({$b->lokasi})" : '');
    }

    public static function inisial(string $nama): string {
        return collect(preg_split('/\s+/', trim($nama)))
            ->filter()->take(2)
            ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))
            ->implode('');
    }

    public static function kodeKlien(int $klienId): string {
        return 'VK-' . now()->format('Y') . '-' . str_pad((string) $klienId, 4, '0', STR_PAD_LEFT);
    }
}
