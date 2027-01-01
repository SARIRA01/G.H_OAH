<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // 1. Get all payments of authenticated client
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'client') {
            return response()->json([
                'message' => 'Only clients can view their payments.'
            ], 403);
        }

        $client = $user->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found.'
            ], 403);
        }

        $payments = Payment::with([
            'reservation:id,code,status,total_amount'
        ])
            ->whereHas('reservation', function ($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->latest()
            ->paginate(10);

        return response()->json($payments);
    }

    // 2. Create a payment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|integer|exists:reservations,id',
            'method' => 'required|in:online,on_site',
        ]);

        $user = $request->user();

        if ($user->role !== 'client') {
            return response()->json([
                'message' => 'Only clients can create payments.'
            ], 403);
        }

        $client = $user->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found.'
            ], 403);
        }

        $payment = DB::transaction(function () use ($validated, $client) {

            $reservation = Reservation::where('client_id', $client->id)
                ->lockForUpdate()
                ->findOrFail($validated['reservation_id']);

            if (!in_array($reservation->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'reservation_id' => [
                        'Payment is not available for this reservation.'
                    ]
                ]);
            }

            // Prevent another pending or paid payment
            $existingPayment = $reservation->payments()
                ->whereIn('status', ['pending', 'paid'])
                ->exists();

            if ($existingPayment) {
                throw ValidationException::withMessages([
                    'reservation_id' => [
                        'A pending or completed payment already exists.'
                    ]
                ]);
            }

            return $reservation->payments()->create([
                'amount' => $reservation->total_amount,
                'method' => $validated['method'],
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'message' => 'Payment created successfully.',
            'payment' => $payment,
        ], 201);
    }

    // 3. Get one payment
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        if ($user->role !== 'client') {
            return response()->json([
                'message' => 'Only clients can view their payments.'
            ], 403);
        }

        $client = $user->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found.'
            ], 403);
        }

        $payment = Payment::with([
            'reservation:id,client_id,code,status,total_amount'
        ])
            ->whereHas('reservation', function ($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->find($id);

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found.'
            ], 404);
        }

        return response()->json($payment);
    }

    // 4. Confirm an on-site payment
    public function confirmOnSite(Request $request, string $id)
    {
        if (!in_array($request->user()->role, ['admin', 'receptionist'], true)) {
            return response()->json([
                'message' => 'You do not have permission to confirm payments.'
            ], 403);
        }

        $payment = DB::transaction(function () use ($id) {

            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $reservation = Reservation::whereKey($payment->reservation_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->method !== 'on_site') {
                throw ValidationException::withMessages([
                    'payment' => [
                        'This payment is not an on-site payment.'
                    ]
                ]);
            }

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => [
                        'This payment cannot be confirmed.'
                    ]
                ]);
            }

            $payment->update([
                'status' => 'paid',
                'payment_date' => now(),
            ]);

            return $payment->fresh([
                'reservation:id,client_id,code,status,total_amount'
            ]);
        });

        return response()->json([
            'message' => 'Payment confirmed successfully.',
            'payment' => $payment,
        ]);
    }
}
