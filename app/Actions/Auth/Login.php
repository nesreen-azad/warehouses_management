<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class Login
{
    use AsController;

    public function asController(ActionRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json(['message' => 'User does not exsist'], 404);
        }

        $authToken = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            UserResource::make($user, $authToken),
        ], 200);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:80', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:8', Password::default()],
        ];
    }
}
