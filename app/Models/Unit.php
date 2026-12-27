<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Unit extends Model
{
    use HasUlids;

    public $table = 'measurement_units';

    public $incrementing = false;

    public $keyType = 'string';

    public function UnitProduts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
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

    public function transferItems(): HasMany
    {
        return $this->hasMany(TransferItem::class);
    }
}
