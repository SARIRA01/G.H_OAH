<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class PublicInfoController extends Controller
{
    // Public: Get hotel information
    public function index()
    {
        $info = [
            'name' => 'OAH Hotel',
            'description' => 'A comfortable hotel offering a relaxing stay.',
            'address' => 'Agadir, Morocco',
            'phone' => '+212 500 000 000',
            'email' => 'contact@oahhotel.com',

            'services' => [
                'Free Wi-Fi',
                'Restaurant',
                'Swimming Pool',
                'Room Service',
                'Parking',
            ],
        ];

        return response()->json($info);
    }
}
