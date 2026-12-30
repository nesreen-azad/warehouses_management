<?php

declare(strict_types=1);

namespace App\Http\Resources\Role;

use App\Http\Resources\Warehouse\WarehouseResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class RoleDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'display_name' => $this->display_name,
            'description' => $this->description,
            'warehouse' => WarehouseResource::make($this->whenLoaded('warehouses')),
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
        ];
    }
}
