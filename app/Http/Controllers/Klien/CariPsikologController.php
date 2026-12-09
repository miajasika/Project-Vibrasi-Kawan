<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CariPsikologController extends Controller
{
    public function index(Request $request)
    {
        $rentang = $this->rentangWaktu($request->waktu);

        $psikolog = Psikolog::with('user')
            ->whereHas('user', fn($u) => $u->where('is_aktif', true))
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereHas('user', function ($u) use ($request) {
                    $u->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($request->q) . '%']);
                });
            })
            ->when($rentang, function ($query) use ($rentang) {
                $query->whereHas('jadwalPraktik', function ($j) use ($rentang) {
                    $j->tersedia()->whereBetween('tanggal', $rentang);
                });
            })
            ->withCount(['jadwalPraktik as slot_tersedia' => fn($j) => $j->tersedia()])
            ->paginate(9)
            ->withQueryString();

        return view('klien.psikolog.index', compact('psikolog'));
    }

    public function show(Request $request, Psikolog $psikolog)
    {
        $psikolog->load('user');
        abort_unless((bool) $psikolog->user?->is_aktif, 404);

        $tanggalChip = $psikolog->jadwalPraktik()
            ->tersedia()
            ->orderBy('tanggal')
            ->pluck('tanggal')
            ->map(fn($t) => Carbon::parse($t)->toDateString())
            ->unique()
            ->take(5)
            ->values();

        $slot = $psikolog->jadwalPraktik()
            ->tersedia()
            ->when($request->filled('tanggal'), fn($query) => $query->where('tanggal', $request->tanggal))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('klien.psikolog.show', compact('psikolog', 'slot', 'tanggalChip'));
    }

    private function rentangWaktu(?string $waktu): ?array
    {
        return match ($waktu) {
            'hari-ini'     => [today()->toDateString(), today()->toDateString()],
            'besok'        => [today()->addDay()->toDateString(), today()->addDay()->toDateString()],
            'minggu-ini'   => [today()->toDateString(), today()->endOfWeek()->toDateString()],
            'minggu-depan' => [today()->addWeek()->startOfWeek()->toDateString(), today()->addWeek()->endOfWeek()->toDateString()],
            default        => null,
        };
    }
}
