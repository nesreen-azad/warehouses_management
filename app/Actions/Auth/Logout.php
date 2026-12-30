<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsController;

final class Logout
{
    use AsController;

    public function asController(): Response
    {
        Auth::user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
