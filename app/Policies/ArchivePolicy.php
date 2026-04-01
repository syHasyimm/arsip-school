<?php

namespace App\Policies;

use App\Models\Archive;
use App\Models\User;

class ArchivePolicy
{
    /**
     * Determine whether the user can view any archives (admin: all, guru: own).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the archive.
     */
    public function view(User $user, Archive $archive): bool
    {
        return $user->isAdmin() || $user->id === $archive->user_id;
    }

    /**
     * Determine whether the user can create archives.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the archive.
     */
    public function update(User $user, Archive $archive): bool
    {
        return $user->isAdmin() || $user->id === $archive->user_id;
    }

    /**
     * Determine whether the user can delete the archive.
     */
    public function delete(User $user, Archive $archive): bool
    {
        return $user->isAdmin() || $user->id === $archive->user_id;
    }

    /**
     * Determine whether the user can download the archive.
     */
    public function download(User $user, Archive $archive): bool
    {
        return $user->isAdmin() || $user->id === $archive->user_id;
    }

    /**
     * Determine whether the user can verify the archive (admin only).
     */
    public function verify(User $user, Archive $archive): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the archive.
     */
    public function restore(User $user, Archive $archive): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the archive.
     */
    public function forceDelete(User $user, Archive $archive): bool
    {
        return $user->isAdmin();
    }
}
