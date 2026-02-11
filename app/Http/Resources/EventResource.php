<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'title' => $this->title,
            'starts_at' => $this->starts_at->toDateTimeString(),
            'capacity' => $this->capacity,
            'seats_taken' => $this->seats_taken,
            'available_seats' => $this->capacity - $this->seats_taken,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
