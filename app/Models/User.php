<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Override;

#[Fillable(['name', 'email', 'is_active', 'password'])]
#[Hidden(['password'])]
final class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasUlids,Notifiable;

    public $incrementing = false;

    public $keyType = 'string';

    #[Override]
    public function getRememberToken()
    {
        return '';
    }

    public function counts(): BelongsTo
    {
        return $this->belongsTo(Count::class, 'created_by');
    }

    public function transfers(): BelongsTo
    {
        return $this->belongsTo(Transfer::class, 'created_by');
    }

    public function grns(): BelongsTo
    {
        return $this->belongsTo(Grns::class, 'created_by');
    }

    public function issues(): BelongsTo
    {
        return $this->belongsTo(Issue::class, 'created_by');
    }

    public function productLogs(): BelongsTo
    {
        return $this->belongsTo(ProductLog::class, 'created_by');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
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
