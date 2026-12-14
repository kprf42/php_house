<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function updateRole(User $user, string $role): void
    {
        $user->update(['role' => $role]);
        $user->update(['is_admin' => $role === 'admin']);
    }
}