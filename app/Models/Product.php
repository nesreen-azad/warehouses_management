<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[WithoutIncrementing]
#[Guarded(['id', 'sku'])]
final class Product extends Model
{
    use HasUlids;

    public $keyType = 'string';

    /**
     * @return BelongsToMany<Unit, $this, Pivot>
     */
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class);
    }

    /**
     * @return BelongsTo<Unit, $this>
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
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
    public function trnasferItems(): HasMany
    {
        return $this->hasMany(TransferItem::class);
    }

    /**
     * @return HasMany<WarehouseStock, $this>
     */
    public function warehouseStocks(): HasMany
    {
        return $this->hasMany(WarehouseStock::class);
    }

    /**
     * @return HasMany<ProductLog, $this>
     */
    public function ProductLogs(): HasMany
    {
        return $this->hasMany(ProductLog::class);
    }
}
