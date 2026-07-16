<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function __construct(protected ApiService $api) {}

    public function index()
    {
        $bookings  = $this->api->getBookings()->json('data') ?? [];
        $equipment = $this->api->getEquipment()->json('data') ?? [];

        return Inertia::render('Bookings/Index', [
            'bookings'  => $bookings,
            'equipment' => $equipment,
            'user'      => session('user'),
        ]);
    }

    public function create()
    {
        $equipment = $this->api->getEquipment()->json('data') ?? [];

        return Inertia::render('Bookings/Create', [
            'equipment' => $equipment,
            'user'      => session('user'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|integer',
            'start_time'   => 'required|date',
            'end_time'     => 'required|date|after:start_time',
        ]);

        $response = $this->api->createBooking($request->all());

        if ($response->successful()) {
            return redirect()->route('bookings.index')
                ->with('success', 'Peminjaman berhasil dibuat.');
        }

        return back()->with('error', $response->json('message') ?? 'Gagal membuat peminjaman.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,cancelled',
        ]);

        $response = $this->api->updateBooking($id, $request->all());

        if ($response->successful()) {
            return redirect()->route('bookings.index')
                ->with('success', 'Status peminjaman diperbarui.');
        }

        return back()->with('error', 'Gagal memperbarui status.');
    }
}