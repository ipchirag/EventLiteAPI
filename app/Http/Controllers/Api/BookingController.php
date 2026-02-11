<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Bookings", description: "Booking Management")]
class BookingController extends Controller
{
    #[OA\Post(
        path: "/api/events/{event}/book",
        summary: "Book a seat for an event",
        tags: ["Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "event", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 201, description: "Booking successful"),
            new OA\Response(response: 409, description: "Conflict - Event full or already booked"),
            new OA\Response(response: 401, description: "Unauthorized")
        ]
    )]
    public function book(Request $request, Event $event): JsonResponse
    {
        $userId = $request->user()->id;

        return DB::transaction(function () use ($userId, $event) {
            // Lock the event row for update to prevent race conditions
            $eventLock = Event::where('id', $event->id)->lockForUpdate()->first();

            // 1. Check if already booked by this user
            $exists = Booking::where('user_id', $userId)
                ->where('event_id', $event->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'You have already booked a seat for this event'
                ], 409);
            }

            // 2. Check capacity
            if ($eventLock->seats_taken >= $eventLock->capacity) {
                return response()->json([
                    'message' => 'Event is fully booked'
                ], 409);
            }

            // 3. Create booking
            $booking = Booking::create([
                'user_id' => $userId,
                'event_id' => $event->id,
            ]);

            // 4. Increment seats_taken safely
            $eventLock->increment('seats_taken');

            return response()->json([
                'data' => new BookingResource($booking->load('event'))
            ], 201);
        });
    }

    #[OA\Get(
        path: "/api/me/bookings",
        summary: "Get current user's bookings",
        tags: ["Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of bookings"),
            new OA\Response(response: 401, description: "Unauthorized")
        ]
    )]
    public function myBookings(Request $request): AnonymousResourceCollection
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with('event')
            ->get();

        return BookingResource::collection($bookings);
    }
}
