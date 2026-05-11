<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil diambil',
            'data' => $members,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|unique:members,email',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
            ]);

            $member = Member::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Member berhasil ditambahkan',
                'data' => $member,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function show($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail member berhasil diambil',
            'data' => $member,
        ]);
    }

    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:100',
                'email' => 'sometimes|required|email|unique:members,email,' . $id,
                'phone' => 'sometimes|required|string|max:20',
                'address' => 'sometimes|required|string',
            ]);

            $member->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Member berhasil diperbarui',
                'data' => $member,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function destroy($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan',
            ], 404);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil dihapus',
        ]);
    }

    public function bookings(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan',
            ], 404);
        }

        try {
            $response = Http::withToken($request->bearerToken())
                ->get(env('BOOKING_SERVICE_URL') . '/api/bookings/member/' . $id);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data booking dari BookingService',
                    'booking_service_response' => $response->json(),
                ], $response->status());
            }

            return response()->json([
                'success' => true,
                'message' => 'Histori booking member berhasil diambil',
                'member' => $member,
                'bookings' => $response->json('data'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'BookingService belum tersedia atau tidak dapat dihubungi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
