<?php

namespace App\Policies;

use App\Models\Partner;
use App\Models\User;

class PartnerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, Partner $partner): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Partner $partner): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, Partner $partner): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
