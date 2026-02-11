<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Event",
    required: ["title", "starts_at", "capacity"],
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "title", type: "string", example: "Tech Conference"),
        new OA\Property(property: "starts_at", type: "string", format: "date-time"),
        new OA\Property(property: "capacity", type: "integer", example: 100),
        new OA\Property(property: "seats_taken", type: "integer", example: 0)
    ]
)]
class Event extends Model
{
    protected $fillable = [
        'title',
        'starts_at',
        'capacity',
        'seats_taken',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'capacity' => 'integer',
        'seats_taken' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
