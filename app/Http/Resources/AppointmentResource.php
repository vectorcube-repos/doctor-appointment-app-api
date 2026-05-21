<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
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
            'doctor_id' => $this->doctor_id,
            'doctor' => [
                'id' => $this->doctor->id,
                'name' => $this->doctor->user?->name,
                'phone' => $this->doctor->user?->phone,
                'speciality' => $this->doctor->speciality?->name,
                'experience' => $this->doctor->experience,
                'photo' => $this->doctor->getFirstMediaUrl('photo', 'thumbnail'),
            ],
            'patient' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
            ],
            'date' => $this->date ? Carbon::parse($this->date)->format('D, j M Y') : null,
            'start_time' => $this->start_time ? Carbon::parse($this->start_time)->format('h:i A') : null,
            'end_time' => $this->end_time ? Carbon::parse($this->end_time)->format('h:i A') : null,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
