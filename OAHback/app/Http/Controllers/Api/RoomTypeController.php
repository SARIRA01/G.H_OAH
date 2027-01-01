<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    // Visitor, Client, Receptionist and Admin
    // Display all room types
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')
            ->orderBy('name')
            ->get();

        return response()->json($roomTypes);
    }

    // Display one room type
    public function show($id)
    {
        $roomType = RoomType::with([
            'rooms' => function ($query) {
                $query->where('status', 'active');
            }
        ])->findOrFail($id);

        return response()->json($roomType);
    }

    // Admin: create room type
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:room_types,name'],
            'description' => ['nullable', 'string'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $roomType = RoomType::create($validated);

        return response()->json([
            'message' => 'Room type created successfully.',
            'room_type' => $roomType,
        ], 201);
    }

    // Admin: update room type
    public function update(Request $request, $id)
    {
        $roomType = RoomType::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('room_types', 'name')->ignore($roomType->id),
            ],
            'description' => ['sometimes', 'nullable', 'string'],
            'price_per_night' => ['sometimes', 'required', 'numeric', 'min:0'],
            'capacity' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $roomType->update($validated);

        return response()->json([
            'message' => 'Room type updated successfully.',
            'room_type' => $roomType,
        ]);
    }

    // Admin: delete room type
    public function destroy($id)
    {
        $roomType = RoomType::findOrFail($id);

        if ($roomType->rooms()->exists()) {
            return response()->json([
                'message' => 'Cannot delete this room type because it has rooms.',
            ], 409);
        }

        $roomType->delete();

        return response()->json([
            'message' => 'Room type deleted successfully.',
        ]);
    }
}
