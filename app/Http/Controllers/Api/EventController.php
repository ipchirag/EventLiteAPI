<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Events", description: "Event Management")]
class EventController extends Controller
{
    #[OA\Get(
        path: "/api/events",
        summary: "List upcoming events",
        tags: ["Events"],
        responses: [
            new OA\Response(response: 200, description: "List of events")
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $events = Event::where('starts_at', '>', now())->get();
        return EventResource::collection($events);
    }

    #[OA\Post(
        path: "/api/events",
        summary: "Create a new event",
        tags: ["Events"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "starts_at", "capacity"],
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Tech Conference 2026"),
                    new OA\Property(property: "starts_at", type: "string", format: "date-time", example: "2026-10-01 10:00:00"),
                    new OA\Property(property: "capacity", type: "integer", example: 100)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Event created"),
            new OA\Response(response: 403, description: "Forbidden"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = Event::create($request->validated());

        return response()->json([
            'data' => new EventResource($event)
        ], 201);
    }

    #[OA\Get(
        path: "/api/events/{event}",
        summary: "Get event details",
        tags: ["Events"],
        parameters: [
            new OA\Parameter(name: "event", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Event details"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function show(Event $event): EventResource
    {
        return new EventResource($event);
    }

    #[OA\Patch(
        path: "/api/events/{event}",
        summary: "Update event",
        tags: ["Events"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "event", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "starts_at", type: "string", format: "date-time"),
                    new OA\Property(property: "capacity", type: "integer")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Event updated"),
            new OA\Response(response: 403, description: "Forbidden"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        $event->update($request->validated());

        return response()->json([
            'data' => new EventResource($event)
        ]);
    }

    #[OA\Delete(
        path: "/api/events/{event}",
        summary: "Delete event",
        tags: ["Events"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "event", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Event deleted"),
            new OA\Response(response: 403, description: "Forbidden"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'message' => 'Event deleted'
        ]);
    }
}
