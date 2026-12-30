<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private const API = 'http://127.0.0.1:8000/api';

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        try {
            $response = Http::acceptJson()->post(self::API . '/login', $data);
        } catch (ConnectionException) {
            return back()->withInput()->withErrors(['email' => 'Server API (port 8000) tidak dapat dihubungi.']);
        }

        if (!$response->successful() || !$response->json('token')) {
            $message = $response->status() === 429
                ? 'Terlalu banyak percobaan. Tunggu 1 menit.'
                : $response->json('message', 'Login gagal.');

            return back()->withInput()->withErrors(['email' => $message]);
        }

        $request->session()->regenerate();
        session(['token' => $response->json('token'), 'user' => $response->json('data')]);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        try {
            Http::acceptJson()->withToken(session('token'))->post(self::API . '/logout');
        } catch (ConnectionException) {
            // Sesi client tetap dihapus walau server mati.
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
