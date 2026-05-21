<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $reviews = $this->relationLoaded('reviews') ? $this->reviews : $this->reviews()->get();
        $photoUrl = $this->getFirstMediaUrl('photo', 'thumbnail');

        return [
            'id' => $this->id,
            'name' => $this->user?->name,
            'phone' => $this->user?->phone,
            'photo' => $photoUrl ? url($photoUrl) : null,
            'speciality' => $this->speciality?->name,
            'experience' => $this->experience,
            'current_review' => $reviews->isEmpty() ? null : round($reviews->avg('rating'), 1),
            'total_reviews' => $reviews->count(),
            'status' => (bool) $this->status,
        ];
    }
}
