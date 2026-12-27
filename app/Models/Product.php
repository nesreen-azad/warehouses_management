<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Product extends Model
{
    use HasUlids;

    public $incrementing = false;

    public $keyType = 'string';

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function countItems(): HasMany
    {
        return $this->hasMany(CountItem::class);
    }

    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    public function issueItems(): HasMany
    {
        return $this->hasMany(IssueItem::class);
    }

    public function trnasferItems(): HasMany
    {
        return $this->hasMany(TransferItem::class);
    }

    public function warehouseStocks(): HasMany
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function ProductLogs(): HasMany
    {
        return $this->hasMany(ProductLog::class);
    }
}
