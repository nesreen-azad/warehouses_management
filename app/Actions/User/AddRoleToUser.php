<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Http\Resources\User\UserResource;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class AddRoleToUser
{
    use AsController;

    public function asController(ActionRequest $request, User $user)
    {
        $user->warehouses()->findOrFail($request->warehouse_id)->roles()->sync($request->roles);

        return response()->json([UserResource::make($user)]);
    }

    /**
     * @return array<string, Exists[]|string[]>
     */
    public function rules(): array
    {
        return [
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists(Role::class, 'id')],
            'warehouse_id' => ['required', 'string', Rule::exists(Warehouse::class, 'id')],
        ];
    }
}
