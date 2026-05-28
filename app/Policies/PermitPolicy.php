<?php

namespace App\Policies;

use App\Models\Permit;
use App\Models\User;

class PermitPolicy
{
    /**
     * Determine if the mentor can approve the permit.
     */
    public function approveAsMentor(User $user, Permit $permit): bool
    {
        return $user->role === 'mentor' && $user->isMentorOf($permit->user);
    }

    /**
     * Determine if HCS can approve the permit.
     */
    public function approveAsHcs(User $user, Permit $permit): bool
    {
        return $user->role === 'hcs' && $permit->status === 'approved_mentor';
    }

    /**
     * Determine if the user can download the permit file.
     */
    public function download(User $user, Permit $permit): bool
    {
        return $user->id === $permit->user_id && $permit->isFullyApproved();
    }

    /**
     * Determine if the user can view the permit.
     */
    public function view(User $user, Permit $permit): bool
    {
        // Peserta bisa melihat izinnya sendiri
        if ($user->role === 'peserta' && $user->id === $permit->user_id) {
            return true;
        }
        
        // Mentor bisa melihat izin dari menteesnya
        if ($user->role === 'mentor' && $user->isMentorOf($permit->user)) {
            return true;
        }
        
        // HCS bisa melihat semua izin yang sudah di-approve mentor
        if ($user->role === 'hcs' && $permit->status === 'approved_mentor') {
            return true;
        }
        
        // Satpam bisa melihat izin yang sudah fully approved untuk hari ini
        if ($user->role === 'satpam' && $permit->isFullyApproved()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if the user can update the permit.
     */
    public function update(User $user, Permit $permit): bool
    {
        // Hanya peserta yang bisa mengupdate izinnya sendiri dan hanya jika status masih pending
        return $user->role === 'peserta' && 
               $user->id === $permit->user_id && 
               $permit->status === 'pending';
    }

    /**
     * Determine if the user can delete the permit.
     */
    public function delete(User $user, Permit $permit): bool
    {
        // Hanya peserta yang bisa menghapus izinnya sendiri dan hanya jika status masih pending
        return $user->role === 'peserta' && 
               $user->id === $permit->user_id && 
               $permit->status === 'pending';
    }
}