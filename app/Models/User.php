<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laratrust\Traits\HasRolesAndPermissions;
use Laravel\Sanctum\HasApiTokens;
use Override;

#[Fillable(['name', 'email', 'is_active', 'password'])]
#[Hidden(['password'])]
#[WithoutIncrementing]
final class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasRolesAndPermissions;
    use HasUlids;
    use Notifiable;

    public $keyType = 'string';

    #[Override]
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', $value)->firstOrFail();
    }

    #[Override]
    public function getRememberToken()
    {
        return '';
    }

    /**
     * @return HasMany<Count, $this>
     */
    public function counts(): HasMany
    {
        return $this->hasMany(Count::class, 'created_by');
    }

    /**
     * @return HasMany<Transfer, $this>
     */
    public function transfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'created_by');
    }

    /**
     * @return HasMany<Grns, $this>
     */
    public function grns(): HasMany
    {
        return $this->hasMany(Grns::class, 'created_by');
    }

    /**
     * @return HasMany<Issue, $this>
     */
    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'created_by');
    }

    /**
     * @return HasMany<ProductLog, $this>
     */
    public function productLogs(): HasMany
    {
        return $this->hasMany(ProductLog::class, 'created_by');
    }

    /**
     * @return BelongsToMany<Permission, $this, Pivot>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * @return BelongsToMany<Role, $this, Pivot>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * @return BelongsToMany<Warehouse, $this, Pivot>
     */
    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }
}
