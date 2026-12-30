<?php

declare(strict_types=1);

namespace App\Actions;

use App\Http\Resources\Role\RoleResource;
use App\Models\Role;
use Lorisleiva\Actions\Concerns\AsController;

final class ShowRolePermissions
{
    use AsController;

    public function asController(Role $role)
    {
        return response()->json([RoleResource::make($role)]);
    }
}
