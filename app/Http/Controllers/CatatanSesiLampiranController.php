<?php

namespace App\Http\Controllers;

use App\Models\RekamKlinis;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Filesystem\FilesystemAdapter;

class CatatanSesiLampiranController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(RekamKlinis $rekam): StreamedResponse
    {
        Gate::authorize('view', $rekam);
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($rekam->file && $disk->exists($rekam->file), 404, 'Lampiran tidak ditemukan');
        $ext = pathinfo($rekam->file, PATHINFO_EXTENSION);
        return $disk->download($rekam->file, "Lampiran-sesi-{$rekam->rekam_klinis_id}.{$ext}");
    }
}
