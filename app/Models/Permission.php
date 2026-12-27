<?php

declare(strict_types=1);

namespace App\Models;

use Laratrust\Models\Permission as PermissionModel;

final class Permission extends PermissionModel
{
    public $guarded = [];
}
