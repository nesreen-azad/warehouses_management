<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Http\Resources\User\CreateUserResource;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\Unique;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class CreateUser
{
    use AsController;

    public function asController(ActionRequest $request): JsonResponse
    {
        $user = User::query()->create($request->validated())
            ->syncRoles($request->roles)->warehouses()->sync($request->warehouse_id);

        return response()->json([CreateUserResource::make($user)]);

    }

    /**
     * @return array<string, Exists[]|string[]|Password[]|Unique[]>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:80', Rule::unique(User::class, 'email')],
            'is_active' => ['required', Rule::boolean(true)],
            'password' => ['required', Password::default()],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists(Role::class, 'id')],
            'warehouse_id' => ['required', 'string', Rule::exists(Warehouse::class, 'id')],
        ];
    }
}
