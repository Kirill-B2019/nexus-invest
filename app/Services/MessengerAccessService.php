<?php

namespace App\Services;

use App\Models\User;

class MessengerAccessService
{
    public function allows(User $user): bool
    {
        if ($user->hasAnyRole(['super-admin', 'messenger-admin'])) {
            return true;
        }

        return $user->can('use-messenger') && (bool) $user->messenger_access;
    }
}
