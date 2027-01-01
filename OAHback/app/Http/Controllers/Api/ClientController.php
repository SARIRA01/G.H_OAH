<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    // Admin and Receptionist: list all clients
    public function index()
    {
        $clients = Client::with('user:id,name,email')
            ->latest()
            ->paginate(10);

        return response()->json($clients);
    }

    // Admin and Receptionist: show one client
    public function show($id)
    {
        $client = Client::with([
            'user:id,name,email',
            'reservations'
        ])->findOrFail($id);

        return response()->json($client);
    }

    // Client: view own profile
    public function profile(Request $request)
    {
        $client = Client::with('user:id,name,email')
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return response()->json($client);
    }

    // Client: update own profile
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $client = Client::where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($user, $client, $validated) {
            $user->update([
                'name' => $validated['name'] ?? $user->name,
                'email' => $validated['email'] ?? $user->email,
            ]);

            $client->update([
                'phone' => array_key_exists('phone', $validated)
                    ? $validated['phone']
                    : $client->phone,

                'address' => array_key_exists('address', $validated)
                    ? $validated['address']
                    : $client->address,
            ]);
        });

        return response()->json([
            'message' => 'Profile updated successfully.',
            'client' => $client->load('user:id,name,email'),
        ]);
    }

    // Admin: update a specific client
    public function update(Request $request, $id)
    {
        $client = Client::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($client->user_id),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($client, $validated) {
            $client->user->update([
                'name' => $validated['name'] ?? $client->user->name,
                'email' => $validated['email'] ?? $client->user->email,
            ]);

            $client->update([
                'phone' => array_key_exists('phone', $validated)
                    ? $validated['phone']
                    : $client->phone,

                'address' => array_key_exists('address', $validated)
                    ? $validated['address']
                    : $client->address,
            ]);
        });

        return response()->json([
            'message' => 'Client updated successfully.',
            'client' => $client->fresh()->load('user:id,name,email'),
        ]);
    }
}
