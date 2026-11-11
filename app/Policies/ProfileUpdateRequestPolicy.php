<?php

namespace App\Policies;

use App\Models\ProfileUpdateRequest;
use App\Models\User;

class ProfileUpdateRequestPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function view(User $user, ProfileUpdateRequest $request): bool
    {
        if ($user->id === $request->facultyMember?->user_id) {
            return true;
        }

        if ($user->isFacultyAffairs()) {
            return true;
        }

        if ($user->isDepartmentManager() && $user->id === $request->facultyMember?->department?->manager_user_id) {
            return true;
        }

        return false;
    }

    public function review(User $user, ProfileUpdateRequest $request): bool
    {
        if ($user->isFacultyAffairs()) {
            return true;
        }

        if ($user->isDepartmentManager() && $user->id === $request->facultyMember?->department?->manager_user_id) {
            return true;
        }

        return false;
    }

    public function approve(User $user, ProfileUpdateRequest $request): bool
    {
        return $this->review($user, $request);
    }

    public function reject(User $user, ProfileUpdateRequest $request): bool
    {
        return $this->review($user, $request);
    }
}
