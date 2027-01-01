<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Admin: dashboard statistics
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized access.',
            ], 403);
        }

        $today = now()->toDateString();

        // Rooms available today
        $availableRooms = Room::where('status', 'active')
            ->whereDoesntHave('reservationRooms', function ($query) use ($today) {
                $query->whereHas('reservation', function ($reservationQuery) use ($today) {
                    $reservationQuery
                        ->whereIn('status', [
                            'pending',
                            'confirmed',
                            'checked_in',
                        ])
                        ->whereDate('check_in', '<=', $today)
                        ->whereDate('check_out', '>', $today);
                });
            })
            ->count();

        return response()->json([
            'statistics' => [
                'total_clients' => Client::count(),

                'total_employees' => Employee::count(),

                'total_rooms' => Room::count(),

                'active_rooms' => Room::where('status', 'active')->count(),

                'available_rooms_today' => $availableRooms,

                'total_reservations' => Reservation::count(),

                'pending_reservations' => Reservation::where(
                    'status',
                    'pending'
                )->count(),

                'confirmed_reservations' => Reservation::where(
                    'status',
                    'confirmed'
                )->count(),

                'checked_in_reservations' => Reservation::where(
                    'status',
                    'checked_in'
                )->count(),

                'total_revenue' => Payment::where(
                    'status',
                    'paid'
                )->sum('amount'),

                'pending_payments' => Payment::where(
                    'status',
                    'pending'
                )->count(),
            ],
        ]);
    }
}
