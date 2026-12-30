<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Lorisleiva\Actions\Concerns\AsController;

final class UnActivateUser
{
    use AsController;

    public function asController(User $user)
    {
        $user->query()->update([
            'is_active' => false,
        ]);
        $user->tokens()->delete();

        return response()->json(['done']);
    }
}
