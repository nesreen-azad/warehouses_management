<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Http\Resources\Warehouse\WarehouseResource;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class UpdateWarehouse
{
    use AsController;

    public function asController(ActionRequest $request, Warehouse $warehouse): JsonResponse
    {
        $warehouse->query()->update($request->validated());

        return response()->json([WarehouseResource::make($warehouse)]);
    }

    /**
     * @return array<string, Unique[]|string[]>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:80'],
            'code' => ['string', 'max:25', Rule::unique(Warehouse::class, 'code')],
            'is_active' => [Rule::boolean()],
            'lat' => ['string', 'max:10', 'min:5'],
            'lng' => ['string', 'max:10', 'min:5'],
        ];
    }
}
