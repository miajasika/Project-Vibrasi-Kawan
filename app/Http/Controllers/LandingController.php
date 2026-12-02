<?php

namespace App\Http\Controllers;

use App\Models\Psikolog;

class LandingController extends Controller
{
    public function index()
    {
        $psikologs = Psikolog::with('user')
            ->whereHas('user', fn ($q) => $q->where('is_aktif', true))
            ->orderBy('psikolog_id')
            ->limit(6)
            ->get();

        return view('landing', compact('psikologs'));
    }


}
