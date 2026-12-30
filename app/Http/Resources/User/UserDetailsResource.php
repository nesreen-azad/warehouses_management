<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Http\Resources\Role\RoleDetailsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserDetailsResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'warehouses' => $this->whenLoaded('warehouses'),
            'Roles' => RoleDetailsResource::collection($this->whenLoaded('roles')),
        ];
    }
}
