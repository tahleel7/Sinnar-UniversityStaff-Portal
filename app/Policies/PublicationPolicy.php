<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;

class PublicationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Publication $publication): bool
    {
        if ($publication->verification_status === 'verified') {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ($user->id === $publication->created_by_user_id) {
            return true;
        }

        if ($user->facultyMember && $publication->facultyMembers->contains('id', $user->facultyMember->id)) {
            return true;
        }

        return $user->isResearchAdmin() || $user->isFacultyAffairs();
    }

    public function create(User $user): bool
    {
        return $user->isFacultyMember() || $user->isResearchAdmin() || $user->isFacultyAffairs();
    }

    public function update(User $user, Publication $publication): bool
    {
        if ($user->isResearchAdmin()) {
            return true;
        }

        if ($user->id === $publication->created_by_user_id) {
            return true;
        }

        if ($user->facultyMember && $publication->facultyMembers->contains('id', $user->facultyMember->id)) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Publication $publication): bool
    {
        if ($user->isResearchAdmin()) {
            return true;
        }

        return $user->id === $publication->created_by_user_id;
    }

    public function verify(User $user, Publication $publication): bool
    {
        return $user->isResearchAdmin();
    }
}
