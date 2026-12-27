<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laratrust\Models\Role as RoleModel;
use Override;

final class Role extends RoleModel
{
    use HasUlids;

    public $incrementing = false;

    public $keyType = 'string';

    public $guarded = [];

    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    #[Override]
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }
}
