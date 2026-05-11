<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthPageController extends Controller
{
    public function showLogin()
    {
        if (session()->has('token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->post(env('AUTH_SERVICE_URL') . '/api/login', [
                    'email' => $request->email,
                    'password' => $request->password,
                ]);

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', $response->json('message') ?? 'Login gagal');
            }

            $accessToken = $response->json('access_token');

            if (!$accessToken) {
                return back()
                    ->withInput()
                    ->with('error', 'Token login tidak ditemukan dari Auth Service.');
            }

            session([
                'token' => $accessToken,
                'admin' => $response->json('admin'),
            ]);

            return redirect()
                ->route('dashboard')
                ->with('success', 'Login berhasil');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Auth Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        $token = session('token');

        try {
            if ($token) {
                Http::timeout(15)
                    ->connectTimeout(5)
                    ->withToken($token)
                    ->post(env('AUTH_SERVICE_URL') . '/api/logout');
            }
        } catch (\Exception $e) {
            // Session tetap dihapus meskipun Auth Service gagal dihubungi
        }

        session()->flush();

        return redirect()
            ->route('login')
            ->with('success', 'Logout berhasil');
    }
}
