<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Http\Resources\User\UserDetailsResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsController;

final class ShowUserDetails
{
    use AsController;

    public function asController(User $user): JsonResponse
    {
        return response()->json([UserDetailsResource::make($user)]);
    }
}
