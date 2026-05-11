<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckAuthService
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak ditemukan',
            ], 401);
        }

        try {
            $authServiceUrl = rtrim(env('AUTH_SERVICE_URL'), '/');

            $response = Http::timeout(5)
                ->connectTimeout(3)
                ->withToken($token)
                ->post($authServiceUrl . '/api/validate-token');

            if ($response->status() === 401 || $response->status() === 403) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid atau sudah expired',
                ], 401);
            }

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memvalidasi token ke Auth Service',
                    'status' => $response->status(),
                ], 503);
            }

            if ($response->json('valid') !== true) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid',
                ], 401);
            }

            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Auth Service tidak dapat dihubungi',
                'error' => $e->getMessage(),
            ], 503);
        }
    }
}
