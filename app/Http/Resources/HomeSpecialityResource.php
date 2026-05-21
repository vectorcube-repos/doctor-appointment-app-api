<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeSpecialityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $iconUrl = $this->getFirstMediaUrl('icon', 'thumbnail');

        return [
            'name' => $this->name,
            'icon' => $iconUrl ? url($iconUrl) : null,
        ];
    }
}
