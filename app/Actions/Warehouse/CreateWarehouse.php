<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Http\Resources\Warehouse\WarehouseResource;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsController;

final class CreateWarehouse
{
    use AsController;

    public function asController(ActionRequest $request): JsonResponse
    {
        return response()->json([WarehouseResource::make(Warehouse::query()->create($request->validated()))]);
    }

    /**
     * @return array<string, string[]>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'code' => ['required', 'string', 'max:25'],
            'is_active' => ['required', Rule::boolean(false)],
            'lat' => ['required', 'string', 'max:10', 'min:5'],
            'lng' => ['required', 'string', 'max:10', 'min:5'],
        ];
    }
}
