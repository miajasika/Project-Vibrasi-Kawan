<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSlotRequest;
use App\Models\JadwalPraktik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalPraktikController extends Controller
{
    public function index(Request $request)
    {
        $psikologId = Auth::user()->psikolog->psikolog_id;

        $jadwal = JadwalPraktik::with('booking.klien.user')
            ->where('psikolog_id', $psikologId)
            ->when($request->filled('tanggal'), fn($q) => $q->whereDate('tanggal', $request->tanggal))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->paginate(10)->withQueryString();

        $hitung = JadwalPraktik::where('psikolog_id', $psikologId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('psikolog.jadwal.index', compact('jadwal', 'hitung'));
    }

    public function store(StoreSlotRequest $request)
    {
        JadwalPraktik::create($request->validated() + [
            'psikolog_id' => Auth::user()->psikolog->psikolog_id,
            'status'      => 'tersedia',
        ]);

        return redirect()->route('psikolog.jadwal.index')
            ->with('success', 'Slot praktik berhasil dibuka.');
    }

    public function edit(JadwalPraktik $jadwal)
    {
        $this->pastikanMilik($jadwal);

        if ($jadwal->status !== 'tersedia') {
            return redirect()->route('psikolog.jadwal.index')
                ->with('error', 'Slot yang sudah dibooking atau ditutup tidak bisa diubah.');
        }

        return view('psikolog.jadwal.edit', compact('jadwal'));
    }

    public function update(StoreSlotRequest $request, JadwalPraktik $jadwal)
    {
        $this->pastikanMilik($jadwal);

        if ($jadwal->status !== 'tersedia') {
            return redirect()->route('psikolog.jadwal.index')
                ->with('error', 'Slot yang sudah dibooking atau ditutup tidak bisa diubah.');
        }

        $jadwal->update($request->validated());

        return redirect()->route('psikolog.jadwal.index')
            ->with('success', 'Slot praktik berhasil diperbarui.');
    }

    public function destroy(JadwalPraktik $jadwal)
    {
        $this->pastikanMilik($jadwal);

        if ($jadwal->status !== 'tersedia' || $jadwal->booking()->exists()) {
            return back()->with('error', 'Slot yang sudah dibooking atau ditutup tidak bisa dihapus.');
        }

        $jadwal->delete();

        return redirect()->route('psikolog.jadwal.index')
            ->with('success', 'Slot praktik berhasil dihapus.');
    }

    private function pastikanMilik(JadwalPraktik $jadwal): void
    {
        abort_unless($jadwal->psikolog_id === Auth::user()->psikolog->psikolog_id, 403);
    }
}
