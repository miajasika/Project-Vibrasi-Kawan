<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Klien;
use App\Models\User;
use App\Support\RiwayatSesi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KlienSayaController extends Controller
{
    public function index(Request $request): View {
        $psikologId = Auth::user()->psikolog->psikolog_id;
        $cari = trim((string) $request->query('q', ''));
        $sesiMilik = fn($q) => $q
            ->whereIn('status', [Booking::STATUS_DITERIMA, Booking::STATUS_SELESAI])
            ->whereHas('jadwalPraktik', fn ($j) => $j->where('psikolog_id', $psikologId));
        $klien = Klien::with('user')
            ->whereHas('booking', $sesiMilik)
            ->when($cari !== '', fn ($q) => $q->whereHas('user',
                fn ($u) => $u->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($cari) . '%'])))
            ->withCount([
                'booking as total_sesi' => $sesiMilik,
                'booking as catatan_terisi' => fn ($q) => $sesiMilik($q)->whereHas('rekamKlinis'),
            ])
            ->orderBy(User::select('name')->whereColumn('users.user_id', 'klien.user_id'))
            ->paginate(10)
            ->withQueryString();
        return view('psikolog.klien-saya.index', compact('klien', 'cari'));
    }

    public function show(Request $request, Klien $klien): View {
        $psikologId = Auth::user()->psikolog->psikolog_id;
        $semua = RiwayatSesi::untuk($psikologId, $klien->klien_id);
        abort_if($semua->isEmpty(), 403, 'Klien ini bukan klien Anda');
        $cari = trim((string) $request->query('q', ''));
        $sesi = $semua
            ->when($cari !== '', fn ($c) => $c->filter(function (Booking $b) use ($cari) {
                if (! $b->rekamKlinis) {
                    return false;
                }
                $teks = $b->rekamKlinis->catatan_teks . ' ' . $b->rekamKlinis->kategoriMasalah->pluck('nama')->implode(' ');
                return mb_stripos($teks, $cari) !== false;
            }))
            ->sortByDesc('nomor_sesi')
            ->values();
        $klien->load('user');
        return view('psikolog.klien-saya.show', compact('klien', 'sesi', 'cari'));
    }
}
