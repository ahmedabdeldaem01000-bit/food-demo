<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\Models\User;

final class ProfileService
{
    /**
     * @param array<string, mixed> $attributes
     */
    public function update(User $user, array $attributes): User
    {
        $user->update($attributes);

        return $user->refresh();
    }
}
