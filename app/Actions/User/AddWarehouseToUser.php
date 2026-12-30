<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Http\Resources\User\UserResource;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class AddWarehouseToUser
{
    use AsController;

    public function asController(ActionRequest $request, User $user): JsonResponse
    {
        $user->addRoles($request->roles)->warehouses()->sync($request->warehouse_id);

        return response()->json([UserResource::make($user)]);
    }

    /**
     * @return array<string, Exists[]|string[]>
     */
    public function rules(): array
    {
        return [
            'warehouse_id' => ['required', 'string', Rule::exists(Warehouse::class, 'id')],
            'rloes' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists(Role::class, 'id')],
        ];
    }
}
