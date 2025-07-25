<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function create(User $user)
    {
        // Only allow admins to create users
        return $user->isAdmin();
    }
    public function viewAny(User $user)
    {
        // Only allow admins to view user lists
        return $user->role === 'admin';
    }
}