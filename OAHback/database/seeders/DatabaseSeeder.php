<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@oah.com'],
            [
                'name' => 'OAH Admin',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        // Client
        $client = User::firstOrCreate(
            ['email' => 'client@oah.com'],
            [
                'name' => 'Test Client',
                'password' => 'password',
                'role' => 'client',
            ]
        );

        $client->client()->firstOrCreate([], [
            'phone' => '0611111111',
            'address' => 'Agadir, Morocco',
        ]);

        // Receptionist
        $receptionist = User::firstOrCreate(
            ['email' => 'receptionist@oah.com'],
            [
                'name' => 'OAH Receptionist',
                'password' => 'password',
                'role' => 'receptionist',
            ]
        );

        $receptionist->employee()->firstOrCreate([], [
            'phone' => '0622222222',
            'position' => 'Receptionist',
            'hire_date' => '2026-01-01',
        ]);

        // Room Types
        $roomTypes = [
            'Standard' => ['price' => 400, 'capacity' => 2],
            'Deluxe' => ['price' => 700, 'capacity' => 3],
            'Suite' => ['price' => 1200, 'capacity' => 4],
            'Presidential' => ['price' => 2000, 'capacity' => 4],
        ];

        foreach ($roomTypes as $name => $data) {
            $roomType = RoomType::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $name . ' room',
                    'price_per_night' => $data['price'],
                    'capacity' => $data['capacity'],
                ]
            );

            // Create two rooms for each type
            foreach ([1, 2] as $number) {
                $roomNumber = match ($name) {
                    'Standard' => '10' . $number,
                    'Deluxe' => '20' . $number,
                    'Suite' => '30' . $number,
                    'Presidential' => '40' . $number,
                };

                Room::firstOrCreate(
                    ['number' => $roomNumber],
                    [
                        'room_type_id' => $roomType->id,
                        'floor' => (int) substr($roomNumber, 0, 1),
                        'status' => 'active',
                    ]
                );
            }
        }
    }
}
