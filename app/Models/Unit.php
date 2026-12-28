<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutIncrementing]
#[WithoutTimestamps]
#[Guarded(['id'])]
final class Unit extends Model
{
    use HasUlids;

    public $table = 'measurement_units';

    public $keyType = 'string';

    /**
     * @return BelongsToMany<Product, $this, Pivot>
     */
    public function UnitProduts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return HasMany<CountItem, $this>
     */
    public function countItems(): HasMany
    {
        return $this->hasMany(CountItem::class);
    }

    /**
     * @return HasMany<GrnItem, $this>
     */
    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    /**
     * @return HasMany<IssueItem, $this>
     */
    public function issueItems(): HasMany
    {
        return $this->hasMany(IssueItem::class);
    }

    /**
     * @return HasMany<TransferItem, $this>
     */
    public function transferItems(): HasMany
    {
        return $this->hasMany(TransferItem::class);
    }
}
