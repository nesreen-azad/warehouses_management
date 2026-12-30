<?php

declare(strict_types=1);

namespace App\Actions\Role;

use App\Http\Resources\Role\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class CreateRole
{
    use AsController;

    public function asController(ActionRequest $request): JsonResponse
    {
        $role = Role::query()->create($request->validated());

        $role->syncPermissions($request->permissions);

        return response()->json([RoleResource::make($role)], 200);

    }

    /**
     * @return array<string, Exists[]|string[]>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::exists(Permission::class, 'id')],
        ];
    }
}
