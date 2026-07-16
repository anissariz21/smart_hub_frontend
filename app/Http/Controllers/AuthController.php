<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(protected ApiService $api) {}

    public function index()
    {
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $response = $this->api->login($request->email, $request->password);

        if ($response->successful()) {
            $data = $response->json('data');
            session([
                'api_token' => $data['token'],
                'user'      => $data['user'],
            ]);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        $this->api->logout();
        session()->flush();
        return redirect()->route('login');
    }
}