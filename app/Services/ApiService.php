<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.api_base_url', env('API_BASE_URL'));
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . Session::get('api_token'),
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
        ];
    }

    public function login(string $email, string $password)
    {
        return Http::withHeaders(['Accept' => 'application/json'])
            ->post("{$this->baseUrl}/login", compact('email', 'password'));
    }

    public function getEquipment()
    {
        return Http::withHeaders($this->getHeaders())
            ->get("{$this->baseUrl}/equipment");
    }

    public function createEquipment(array $data)
    {
        return Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/equipment", $data);
    }

    public function deleteEquipment(int $id)
    {
        return Http::withHeaders($this->getHeaders())
            ->delete("{$this->baseUrl}/equipment/{$id}");
    }

    public function getBookings()
    {
        return Http::withHeaders($this->getHeaders())
            ->get("{$this->baseUrl}/bookings");
    }

    public function createBooking(array $data)
    {
        return Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/bookings", $data);
    }

    public function updateBooking(int $id, array $data)
    {
        return Http::withHeaders($this->getHeaders())
            ->put("{$this->baseUrl}/bookings/{$id}", $data);
    }

    public function checkIn(int $bookingId, array $data = [])
    {
        return Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/bookings/{$bookingId}/check-in", $data);
    }

    public function logout()
    {
        return Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/logout");
    }
}