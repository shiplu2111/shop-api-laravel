<?php
namespace App\Services;

use App\Models\User;

class UserService
{
    public function updateStatus(User $user, string $status)
    {
        $user->update(['status' => $status]);
        return $user;
    }
}
