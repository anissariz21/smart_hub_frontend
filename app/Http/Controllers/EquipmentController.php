<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EquipmentController extends Controller
{
    public function __construct(protected ApiService $api) {}

    public function index()
    {
        $response  = $this->api->getEquipment();
        $equipment = $response->json('data') ?? [];

        return Inertia::render('Equipment/Index', [
            'equipment' => $equipment,
            'user'      => session('user'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Equipment/Create', [
            'user' => session('user'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'code'     => 'required|string',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string',
        ]);

        $response = $this->api->createEquipment($request->all());

        if ($response->successful()) {
            return redirect()->route('equipment.index')
                ->with('success', 'Peralatan berhasil ditambahkan.');
        }

        return back()->withErrors($response->json('errors') ?? [])
            ->with('error', 'Gagal menambahkan peralatan.');
    }

    public function destroy(int $id)
    {
        $this->api->deleteEquipment($id);
        return redirect()->route('equipment.index')
            ->with('success', 'Peralatan berhasil dihapus.');
    }
}