<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriMasalahRequest;
use App\Models\KategoriMasalah;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class KategoriMasalahController extends Controller
{
    public function index(Request $request): View {
        $cari = trim((string) $request->query('q', ''));
        $kategori = KategoriMasalah::query()
        ->withCount('rekamKlinis')->when($cari !== '', function ($query) use ($cari) {
            $query->whereRaw('LOWER(nama) LIKE ?', ['%'  . mb_strtolower($cari) . '%']);
        })
        ->orderBy('nama')->paginate(10)->withQueryString();
        return view('admin.kategori-masalah.index', compact('kategori', 'cari'));
    }

    public function store(KategoriMasalahRequest  $request): RedirectResponse {
        KategoriMasalah::create([
            'nama' => $request->validated('nama'),
            'is_aktif' => $request->boolean('is_aktif'),
        ]);
        return redirect() ->route('admin.kategori-masalah.index')->with('success', 'Kategori masalah berhasil ditambahkan');
    }

    public function edit(KategoriMasalah $kategori): View {
        return view('admin.kategori-masalah.edit', compact('kategori'));
    }

    public function update(KategoriMasalahRequest $request, KategoriMasalah $kategori): RedirectResponse {
        $kategori->update([
            'nama' => $request->validated('nama'),
            'is_aktif' => $request->boolean('is_aktif'),
        ]);
        return redirect() ->route('admin.kategori-masalah.index')->with('success', 'Kategori masalah berhasil diperbarui');
    }

    public function toggle(KategoriMasalah $kategori): RedirectResponse {
        $kategori->update(['is_aktif'=> ! $kategori->is_aktif]);
        $status = $kategori->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kategori \"{$kategori->nama}\" berhasil {$status}.");
    }

    public function destroy(KategoriMasalah $kategori):RedirectResponse {
        $dipakai = $kategori->rekamKlinis()->count();
        if($dipakai > 0) {
            return back()->with('error', $this->pesanTerpakai($kategori, $dipakai));
        }
        try {
            $kategori->delete();
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanTerpakai($kategori));
        }

        return redirect()->route('admin.kategori-masalah.index')->with('success', 'Kategori masalah berhasil dihapus');
    }

    private function pesanTerpakai(KategoriMasalah $kategori, ?int $jumlah = null){
        $dipakai = $jumlah ? "{$jumlah} catatan sesi" : 'catatan sesi';
        return "Kategori \"{$kategori->nama}\" sudah dipakai di {$dipakai} sehingga tidak bisa dihapus. " . 'Nonaktifkan saja agar tidak muncul lagi di pilihan baru.';
    }
}
