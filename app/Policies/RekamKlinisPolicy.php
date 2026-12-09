<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\RekamKlinis;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RekamKlinisPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    private function psikologPemilik(User $user, Booking $booking): bool {
        return $user->hasRole(User::ROLE_PSIKOLOG)
            && (int) $booking->jadwalPraktik?->psikolog?->user_id === (int) $user->user_id;
    }

    private function klienPemilik(User $user, Booking $booking): bool {
        return $user->hasRole(User::ROLE_KLIEN)
            && (int) $booking->klien?->user_id === (int) $user->user_id;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RekamKlinis $rekam): bool
    {
        $booking = $rekam->booking;
        if ($this->psikologPemilik($user, $booking)) {
            return true;
        }
        return $this->klienPemilik($user, $booking) && $rekam->status_rekam === 'final';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Booking $booking): bool
    {
        $jadwal = $booking->jadwalPraktik;
        return $this->psikologPemilik($user, $booking)
            && in_array($booking->status, [Booking::STATUS_DITERIMA, Booking::STATUS_SELESAI], true)
            && $jadwal !== null
            && $jadwal->tanggal->lte(today());
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RekamKlinis $rekam): bool
    {
        return $this->psikologPemilik($user, $rekam->booking);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RekamKlinis $rekam): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, RekamKlinis $rekamKlinis): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, RekamKlinis $rekamKlinis): bool
    {
        return false;
    }
}
