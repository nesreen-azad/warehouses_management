<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Laratrust\Models\Role as RoleModel;
use Override;

#[WithoutIncrementing]
#[WithoutTimestamps]
final class Role extends RoleModel
{
    use HasUlids;

    public $keyType = 'string';

    public $guarded = [];

    #[Override]
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', $value)->firstOrFail();
    }

    /**
     * @return BelongsToMany<Warehouse, $this, Pivot>
     */
    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class);
    }

    /**
     * @return BelongsToMany<User, $this, Pivot>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * @return BelongsToMany<Permission, $this, Pivot>
     */
    #[Override]
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }
}
