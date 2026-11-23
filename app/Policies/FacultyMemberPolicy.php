<?php

namespace App\Policies;

use App\Models\FacultyMember;
use App\Models\User;

class FacultyMemberPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isFacultyAffairs() || $user->isDepartmentManager() || $user->isResearchAdmin();
    }

    public function view(?User $user, FacultyMember $facultyMember): bool
    {
        if ($facultyMember->is_public && in_array($facultyMember->profile_status, ['published', 'approved'])) {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ($user->id === $facultyMember->user_id) {
            return true;
        }

        if ($user->isFacultyAffairs()) {
            return true;
        }

        if ($user->isDepartmentManager() && $user->id === $facultyMember->department?->manager_user_id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isProgramCoordinator() || $user->isFacultyAffairs();
    }

    public function update(User $user, FacultyMember $facultyMember): bool
    {
        // Faculty member can only edit their own profile
        if ($user->id === $facultyMember->user_id) {
            return true;
        }

        return $user->isFacultyAffairs();
    }

    public function delete(User $user, FacultyMember $facultyMember): bool
    {
        return $user->isSuperAdmin();
    }

    public function review(User $user, FacultyMember $facultyMember): bool
    {
        if ($user->isFacultyAffairs()) {
            return true;
        }

        if ($user->isDepartmentManager() && $user->id === $facultyMember->department?->manager_user_id) {
            return true;
        }

        return false;
    }

    public function approve(User $user, FacultyMember $facultyMember): bool
    {
        return $this->review($user, $facultyMember);
    }
}
