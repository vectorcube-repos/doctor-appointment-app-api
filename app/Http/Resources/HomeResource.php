<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = $this->resource;

        return [
            'doctors' => HomeDoctorResource::collection($data['doctors'])->toArray($request),
            'specialities' => HomeSpecialityResource::collection($data['specialities'] ?? [])->toArray($request),
        ];
    }
}
