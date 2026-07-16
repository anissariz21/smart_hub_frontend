<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(protected ApiService $api) {}

    public function index()
    {
        $equipment = $this->api->getEquipment()->json('data') ?? [];
        $bookings  = $this->api->getBookings()->json('data') ?? [];

        return Inertia::render('Dashboard', [
            'equipmentCount' => count($equipment),
            'bookingCount'   => count($bookings),
            'user'           => session('user'),
        ]);
    }
}