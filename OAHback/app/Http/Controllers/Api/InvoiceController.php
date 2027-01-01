<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    // 1. Get invoices
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Invoice::with([
            'reservation:id,client_id,code,status,total_amount'
        ]);

        if ($user->role === 'client') {

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'message' => 'Client profile not found.'
                ], 403);
            }

            $query->whereHas('reservation', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            });

        } elseif (!in_array($user->role, ['admin', 'receptionist'], true)) {

            return response()->json([
                'message' => 'You do not have permission to view invoices.'
            ], 403);
        }

        $invoices = $query->latest()->paginate(10);

        return response()->json($invoices);
    }

    // 2. Create invoice
    public function store(Request $request)
    {
        // Only Admin and Receptionist can create invoices
        if (!in_array($request->user()->role, ['admin', 'receptionist'], true)) {
            return response()->json([
                'message' => 'You do not have permission to create invoices.'
            ], 403);
        }

        $validated = $request->validate([
            'reservation_id' => 'required|integer|exists:reservations,id',
        ]);

        $invoice = DB::transaction(function () use ($validated) {

            $reservation = Reservation::whereKey($validated['reservation_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Check reservation status
            if ($reservation->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'reservation_id' => [
                        'Cannot issue an invoice for a cancelled reservation.'
                    ]
                ]);
            }

            // Check if payment is fully completed
            $totalPaid = $reservation->payments()
                ->where('status', 'paid')
                ->sum('amount');

            $totalPaidCents = (int) round((float) $totalPaid * 100);

            $reservationTotalCents = (int) round(
                (float) $reservation->total_amount * 100
            );

            if ($totalPaidCents < $reservationTotalCents) {
                throw ValidationException::withMessages([
                    'reservation_id' => [
                        'The reservation must be fully paid before issuing an invoice.'
                    ]
                ]);
            }

            // Prevent duplicate invoices
            if ($reservation->invoice()->exists()) {
                throw ValidationException::withMessages([
                    'reservation_id' => [
                        'An invoice already exists for this reservation.'
                    ]
                ]);
            }

            // Create invoice
            return $reservation->invoice()->create([
                'invoice_number' => 'OAH-INV-' . Str::upper((string) Str::uuid()),
                'total_amount' => $reservation->total_amount,
                'issued_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Invoice created successfully.',
            'invoice' => $invoice,
        ], 201);
    }

    // 3. Show invoice details
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        $query = Invoice::with([
            'reservation:id,client_id,code,status,total_amount'
        ]);

        if ($user->role === 'client') {

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'message' => 'Client profile not found.'
                ], 403);
            }

            $query->whereHas('reservation', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            });

        } elseif (!in_array($user->role, ['admin', 'receptionist'], true)) {

            return response()->json([
                'message' => 'You do not have permission to view this invoice.'
            ], 403);
        }

        $invoice = $query->find($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found.'
            ], 404);
        }

        return response()->json($invoice);
    }
}
