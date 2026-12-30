<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Http\Resources\Warehouse\WarehouseResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'warehouses' => WarehouseResource::collection($this->whenLoaded('warehouses')),
            'token' => $this->authToken,
        ];
    }
}
