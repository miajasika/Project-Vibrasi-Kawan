<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $psikologId = null;

        if ($user->hasRole(User::ROLE_PSIKOLOG)) {
            $psikologId = $user->psikolog?->psikolog_id;
            abort_if($psikologId === null, 403);
        }

        return view('laporan.index', [
            'untukAdmin' => $psikologId === null,
            'tren'       => Laporan::tren($psikologId),
            'pendapatan' => Schema::hasTable('pembayaran') ? Laporan::rekapPendapatan($psikologId) : null,
        ]);
    }
}
