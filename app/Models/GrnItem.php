<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class GrnItem extends Model
{
    use HasUlids;

    public $table = 'grn_items';

    public $incrementing = false;

    public $keyType = 'string';

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grns::class, 'grn_id');
    }
}
