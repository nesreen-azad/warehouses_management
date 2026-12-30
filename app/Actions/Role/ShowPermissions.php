<?php

declare(strict_types=1);

namespace App\Actions\Role;

use App\Http\Resources\Role\PermissionResource;
use App\Models\Permission;
use Lorisleiva\Actions\Concerns\AsController;

final class ShowPermissions
{
    use AsController;

    public function asController()
    {
        return response()->json([PermissionResource::make(Permission::all())]);
    }
}
