<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePsikologRequest;
use App\Http\Requests\UpdatePsikologRequest;
use App\Models\Psikolog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PsikologController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $psikologs = Psikolog::with('user')
            ->when($search, function ($query, $search) {
                $keyword = '%' . mb_strtolower($search) . '%';

                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(no_sipp) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(spesialisasi) LIKE ?', [$keyword])
                        ->orWhereHas('user', function ($uq) use ($keyword) {
                            $uq->whereRaw('LOWER(name) LIKE ?', [$keyword])
                                ->orWhereRaw('LOWER(email) LIKE ?', [$keyword]);
                        });
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->whereHas('user', function ($q) use ($status) {
                    $q->where('is_aktif', $status === '1');
                });
            })
            ->orderByDesc('psikolog_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.psikolog.index', compact('psikologs', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.psikolog.create');
    }

    public function store(StorePsikologRequest $request)
    {
        $data = $request->validated();
        $roleId = Role::where('nama', User::ROLE_PSIKOLOG)->value('role_id');

        DB::transaction(function () use ($data, $request, $roleId) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'no_hp'    => $data['no_hp'] ?? null,
                'password' => Hash::make($data['password']),
                'role_id'  => $roleId,
                'is_aktif' => $request->boolean('is_aktif'),
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('psikolog', 'public');
            }

            Psikolog::create([
                'user_id'      => $user->user_id,
                'no_sipp'      => $data['no_sipp'],
                'spesialisasi' => $data['spesialisasi'],
                'deskripsi'    => $data['deskripsi'] ?? null,
                'foto'         => $fotoPath,
            ]);
        });

        return redirect()
            ->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil ditambahkan.');
    }

    public function show(Psikolog $psikolog)
    {
        $psikolog->load(['user', 'jadwalPraktik']);

        return view('admin.psikolog.show', compact('psikolog'));
    }

    public function edit(Psikolog $psikolog)
    {
        $psikolog->load('user');

        return view('admin.psikolog.edit', compact('psikolog'));
    }

    public function update(UpdatePsikologRequest $request, Psikolog $psikolog)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $psikolog) {
            $userPayload = [
                'name'     => $data['name'],
                'email'    => $data['email'],
                'no_hp'    => $data['no_hp'] ?? null,
                'is_aktif' => $request->boolean('is_aktif'),
            ];

            if (!empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }

            $psikolog->user->update($userPayload);

            $psikologPayload = [
                'no_sipp'      => $data['no_sipp'],
                'spesialisasi' => $data['spesialisasi'],
                'deskripsi'    => $data['deskripsi'] ?? null,
            ];

            if ($request->hasFile('foto')) {
                if ($psikolog->foto && Storage::disk('public')->exists($psikolog->foto)) {
                    Storage::disk('public')->delete($psikolog->foto);
                }
                $psikologPayload['foto'] = $request->file('foto')->store('psikolog', 'public');
            }

            $psikolog->update($psikologPayload);
        });

        return redirect()
            ->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil diperbarui.');
    }

    public function destroy(Psikolog $psikolog)
    {
        if ($psikolog->jadwalPraktik()->exists()) {
            return back()->with('error', 'Psikolog tidak dapat dihapus karena masih memiliki jadwal praktik. Nonaktifkan akun saja.');
        }

        DB::transaction(function () use ($psikolog) {
            if ($psikolog->foto && Storage::disk('public')->exists($psikolog->foto)) {
                Storage::disk('public')->delete($psikolog->foto);
            }

            $user = $psikolog->user;
            $psikolog->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil dihapus.');
    }
}
