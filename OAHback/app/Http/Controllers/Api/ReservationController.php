<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    // CLIENT: View own reservations
    public function index(Request $request)
    {
        $user = $request->user();
        $client = $user->client;

        if ($user->role !== 'client' || !$client) {
            return response()->json([
                'message' => 'Only clients can view their reservations.'
            ], 403);
        }

        $reservations = Reservation::with(
            'reservationRooms.room.roomType'
        )
            ->where('client_id', $client->id)
            ->orderByDesc('id')
            ->paginate(10);

        return response()->json($reservations);
    }

    // CLIENT: Create reservation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_ids' => 'required|array|min:1',
            'room_ids.*' => 'required|integer|distinct|exists:rooms,id',
        ]);

        $user = $request->user();
        $client = $user->client;

        if ($user->role !== 'client' || !$client) {
            return response()->json([
                'message' => 'Only clients can create reservations.'
            ], 403);
        }

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);

        $nights = (int) $checkIn->diffInDays($checkOut);

        $reservation = DB::transaction(function () use (
            $validated,
            $user,
            $client,
            $checkIn,
            $checkOut,
            $nights
        ) {
            $rooms = Room::with('roomType')
                ->whereIn('id', $validated['room_ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($rooms->count() !== count($validated['room_ids'])) {
                throw ValidationException::withMessages([
                    'room_ids' => ['One or more rooms do not exist.']
                ]);
            }

            $totalInCents = 0;

            foreach ($rooms as $room) {
                if ($room->status !== 'active') {
                    throw ValidationException::withMessages([
                        'room_ids' => [
                            "Room {$room->number} is not active."
                        ]
                    ]);
                }

                $isBooked = $room->reservationRooms()
                    ->whereHas('reservation', function ($query) use (
                        $checkIn,
                        $checkOut
                    ) {
                        $query->whereIn('status', [
                            'pending',
                            'confirmed',
                            'checked_in'
                        ])
                        ->where('check_in', '<', $checkOut)
                        ->where('check_out', '>', $checkIn);
                    })
                    ->exists();

                if ($isBooked) {
                    throw ValidationException::withMessages([
                        'room_ids' => [
                            "Room {$room->number} is not available."
                        ]
                    ]);
                }

                $priceInCents = (int) round(
                    (float) $room->roomType->price_per_night * 100
                );

                $totalInCents += $priceInCents * $nights;
            }

            $reservation = Reservation::create([
                'client_id' => $client->id,
                'created_by_user_id' => $user->id,
                'code' => 'OAH-' . Str::upper((string) Str::uuid()),
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'status' => 'pending',
                'total_amount' => number_format(
                    $totalInCents / 100,
                    2,
                    '.',
                    ''
                ),
            ]);

            $reservation->statusHistories()->create([
                'old_status' => null,
                'new_status' => 'pending',
                'changed_by_user_id' => $user->id,
                'changed_at' => now(),
            ]);

            foreach ($rooms as $room) {
                $reservation->reservationRooms()->create([
                    'room_id' => $room->id,
                    'price_per_night' => $room->roomType->price_per_night,
                ]);
            }

            return $reservation->load(
                'reservationRooms.room.roomType'
            );
        });

        return response()->json([
            'message' => 'Reservation created successfully.',
            'reservation' => $reservation,
        ], 201);
    }

    // CLIENT: View one of own reservations
    public function show(Request $request, string $id)
    {
        $user = $request->user();
        $client = $user->client;

        if ($user->role !== 'client' || !$client) {
            return response()->json([
                'message' => 'Client profile not found.'
            ], 403);
        }

        $reservation = Reservation::with(
            'reservationRooms.room.roomType'
        )
            ->where('client_id', $client->id)
            ->find($id);

        if (!$reservation) {
            return response()->json([
                'message' => 'Reservation not found.'
            ], 404);
        }

        return response()->json($reservation);
    }

    // CLIENT: Cancel own reservation
    public function cancel(Request $request, string $id)
    {
        $user = $request->user();
        $client = $user->client;

        if ($user->role !== 'client' || !$client) {
            return response()->json([
                'message' => 'Client profile not found.'
            ], 403);
        }

        return DB::transaction(function () use (
            $id,
            $user,
            $client
        ) {
            $reservation = Reservation::where('client_id', $client->id)
                ->lockForUpdate()
                ->find($id);

            if (!$reservation) {
                return response()->json([
                    'message' => 'Reservation not found.'
                ], 404);
            }

            if (!in_array(
                $reservation->status,
                ['pending', 'confirmed'],
                true
            )) {
                return response()->json([
                    'message' => 'This reservation cannot be cancelled.'
                ], 422);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'cancelled',
            ]);

            $reservation->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'changed_by_user_id' => $user->id,
                'changed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Reservation cancelled successfully.',
                'reservation' => $reservation,
            ]);
        });
    }

    // RECEPTIONIST / ADMIN: View all reservations
    public function adminIndex()
    {
        $reservations = Reservation::with([
            'client.user',
            'reservationRooms.room.roomType',
            'payments',
            'invoice',
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return response()->json($reservations);
    }

    // RECEPTIONIST / ADMIN: View any reservation
    public function adminShow(string $id)
    {
        $reservation = Reservation::with([
            'client.user',
            'reservationRooms.room.roomType',
            'payments',
            'invoice',
            'statusHistories.changedBy',
        ])->find($id);

        if (!$reservation) {
            return response()->json([
                'message' => 'Reservation not found.'
            ], 404);
        }

        return response()->json($reservation);
    }

    // RECEPTIONIST / ADMIN: Confirm reservation
    public function confirm(Request $request, string $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $reservation = Reservation::lockForUpdate()->find($id);

            if (!$reservation) {
                return response()->json([
                    'message' => 'Reservation not found.'
                ], 404);
            }

            if ($reservation->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending reservations can be confirmed.'
                ], 422);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'confirmed',
            ]);

            $reservation->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'confirmed',
                'changed_by_user_id' => $request->user()->id,
                'changed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Reservation confirmed successfully.',
                'reservation' => $reservation->load(
                    'reservationRooms.room.roomType'
                ),
            ]);
        });
    }

    // RECEPTIONIST / ADMIN: Check in guest
    public function checkIn(Request $request, string $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $reservation = Reservation::lockForUpdate()->find($id);

            if (!$reservation) {
                return response()->json([
                    'message' => 'Reservation not found.'
                ], 404);
            }

            if ($reservation->status !== 'confirmed') {
                return response()->json([
                    'message' => 'Only confirmed reservations can check in.'
                ], 422);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'checked_in',
            ]);

            $reservation->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'checked_in',
                'changed_by_user_id' => $request->user()->id,
                'changed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Guest checked in successfully.',
                'reservation' => $reservation->load(
                    'reservationRooms.room.roomType'
                ),
            ]);
        });
    }

    // RECEPTIONIST / ADMIN: Check out guest
    public function checkOut(Request $request, string $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $reservation = Reservation::lockForUpdate()->find($id);

            if (!$reservation) {
                return response()->json([
                    'message' => 'Reservation not found.'
                ], 404);
            }

            if ($reservation->status !== 'checked_in') {
                return response()->json([
                    'message' => 'Only checked-in reservations can check out.'
                ], 422);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'checked_out',
            ]);

            $reservation->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'checked_out',
                'changed_by_user_id' => $request->user()->id,
                'changed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Guest checked out successfully.',
                'reservation' => $reservation->load(
                    'reservationRooms.room.roomType'
                ),
            ]);
        });
    }
}