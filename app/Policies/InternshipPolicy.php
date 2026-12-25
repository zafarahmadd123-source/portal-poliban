<?php

namespace App\Policies;

use App\Models\Internship;
use App\Models\User;

class InternshipPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, Internship $internship): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Internship $internship): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, Internship $internship): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
