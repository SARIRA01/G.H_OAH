<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // Admin and Receptionist: list employees
    public function index()
    {
        $employees = Employee::with('user:id,name,email,role')
            ->latest()
            ->paginate(10);

        return response()->json($employees);
    }

    // Admin and Receptionist: show employee details
    public function show($id)
    {
        $employee = Employee::with('user:id,name,email,role')
            ->findOrFail($id);

        return response()->json($employee);
    }

    // Admin: create employee
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['required', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
        ]);

        $employee = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'receptionist',
            ]);

            return Employee::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'] ?? null,
                'position' => $validated['position'],
                'hire_date' => $validated['hire_date'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Employee created successfully.',
            'employee' => $employee->load('user:id,name,email,role'),
        ], 201);
    }

    // Admin: update employee
    public function update(Request $request, $id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->user_id),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'position' => ['sometimes', 'required', 'string', 'max:100'],
            'hire_date' => ['sometimes', 'nullable', 'date'],
        ]);

        DB::transaction(function () use ($employee, $validated) {
            $employee->user->update([
                'name' => $validated['name'] ?? $employee->user->name,
                'email' => $validated['email'] ?? $employee->user->email,
            ]);

            $employee->update([
                'phone' => array_key_exists('phone', $validated)
                    ? $validated['phone']
                    : $employee->phone,

                'position' => $validated['position'] ?? $employee->position,

                'hire_date' => array_key_exists('hire_date', $validated)
                    ? $validated['hire_date']
                    : $employee->hire_date,
            ]);
        });

        return response()->json([
            'message' => 'Employee updated successfully.',
            'employee' => $employee->fresh()->load('user:id,name,email,role'),
        ]);
    }

    // Admin: delete employee account
    public function destroy($id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        DB::transaction(function () use ($employee) {
            $user = $employee->user;

            $employee->delete();
            $user->delete();
        });

        return response()->json([
            'message' => 'Employee deleted successfully.',
        ]);
    }
}
