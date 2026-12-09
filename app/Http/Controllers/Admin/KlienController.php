<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class KlienController extends Controller
{
    public function index(Request $request) : View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $kliens = Klien::with('user')
            ->withCount('booking')
            ->when($search, function ($query, $search) {
                $keyword = '%' . mb_strtolower($search) . '%';

                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where(function ($sub) use ($keyword) {
                        $sub->whereRaw('LOWER(name) LIKE ?', [$keyword])
                            ->orWhereRaw('LOWER(email) LIKE ?', [$keyword])
                            ->orWhereRaw('LOWER(no_hp) LIKE ?', [$keyword]);
                    });
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->whereHas('user', function ($q) use ($status) {
                    $q->where('is_aktif', (bool) $status);
                });
            })
            ->orderByDesc('klien_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.klien.index', compact('kliens', 'search', 'status'));
    }

    public function toggleAktif(Klien $klien): RedirectResponse
    {
        $user = $klien->user;

        if (! $user) {
            return back()->with('error', 'Data akun pengguna klien tidak ditemukan.');
        }

        $user->update([
            'is_aktif' => ! $user->is_aktif,
        ]);

        $label = $user->is_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun klien {$user->name} berhasil {$label}.");
    }
}
