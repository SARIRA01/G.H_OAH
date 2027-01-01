<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    // Visitor / Client: Send a contact message
    public function store(Request $request)
    {
        $request->merge([
            'name' => trim($request->input('name', '')),
            'email' => trim($request->input('email', '')),
            'subject' => trim($request->input('subject', '')),
            'message' => trim($request->input('message', '')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create([
            ...$validated,
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Your message has been sent successfully.',
            'contact' => $contact,
        ], 201);
    }

    // Receptionist / Admin: Get all contact messages
    public function index(Request $request)
    {
        $contacts = Contact::latest()->paginate(10);

        return response()->json($contacts);
    }

    // Receptionist / Admin: Get one contact message
    public function show($id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact message not found.'
            ], 404);
        }

        return response()->json($contact);
    }

    // Receptionist / Admin: Update message status
    public function update(Request $request, string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact message not found.'
            ], 404);
        }

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['new', 'read', 'replied']),
            ],
        ]);

        $contact->update($validated);

        return response()->json([
            'message' => 'Contact message status updated successfully.',
            'contact' => $contact->fresh(),
        ]);
    }

    // Admin only: Delete a contact message
    public function destroy(string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact message not found.'
            ], 404);
        }

        $contact->delete();

        return response()->json([
            'message' => 'Contact message deleted successfully.'
        ]);
    }
}
