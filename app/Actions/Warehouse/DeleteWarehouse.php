<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsController;

final class DeleteWarehouse
{
    use AsController;

    public function asCntroller(Warehouse $warrehouse): JsonResponse
    {
        $warrehouse->delete();

        return response()->json(['maessage' => 'deleted successfully']);
    }
}
