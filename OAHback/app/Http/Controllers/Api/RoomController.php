<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    // Public: Get all active rooms
    public function index()
    {
        $rooms = Room::with('roomType')
            ->where('status', 'active')
            ->get();

        return response()->json($rooms);
    }

    // Admin: Create a room
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'number' => 'required|string|max:20|unique:rooms,number',
            'floor' => 'nullable|integer|min:0',
            'status' => ['sometimes', Rule::in(['active', 'maintenance', 'inactive'])],
        ]);

        $room = Room::create($validated);

        return response()->json([
            'message' => 'Room created successfully.',
            'room' => $room->load('roomType'),
        ], 201);
    }

    // Public: Get one active room
    public function show($id)
    {
        $room = Room::with('roomType')
            ->where('status', 'active')
            ->find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room not found.',
            ], 404);
        }

        return response()->json($room);
    }

    // Admin: Update a room
    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room not found.',
            ], 404);
        }

        $validated = $request->validate([
            'room_type_id' => 'sometimes|required|exists:room_types,id',
            'number' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'number')->ignore($room->id),
            ],
            'floor' => 'sometimes|nullable|integer|min:0',
            'status' => ['sometimes', Rule::in(['active', 'maintenance', 'inactive'])],
        ]);

        $room->update($validated);

        return response()->json([
            'message' => 'Room updated successfully.',
            'room' => $room->load('roomType'),
        ]);
    }

    // Admin: Deactivate a room instead of deleting it
    public function destroy($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room not found.',
            ], 404);
        }

        $room->update([
            'status' => 'inactive',
        ]);

        return response()->json([
            'message' => 'Room deactivated successfully.',
        ]);
    }

    // Public: Check available rooms between two dates
    public function availability(Request $request)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];

        $rooms = Room::with('roomType')
            ->where('status', 'active')
            ->whereDoesntHave('reservationRooms', function ($query) use ($checkIn, $checkOut) {

                $query->whereHas('reservation', function ($reservationQuery) use ($checkIn, $checkOut) {

                    $reservationQuery
                        ->whereIn('status', [
                            'pending',
                            'confirmed',
                            'checked_in',
                        ])
                        ->whereDate('check_in', '<', $checkOut)
                        ->whereDate('check_out', '>', $checkIn);
                });
            })
            ->get();

        return response()->json([
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'available_rooms' => $rooms,
        ]);
    }
}
