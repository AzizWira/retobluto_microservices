<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $query = Field::query();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $fields = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data lapangan berhasil diambil',
            'data' => $fields,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'type' => 'required|in:futsal,padel,badminton',
                'price_per_hour' => 'required|integer|min:0',
                'location' => 'nullable|string|max:255',
                'status' => 'nullable|in:available,maintenance',
            ]);

            $field = Field::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Lapangan berhasil ditambahkan',
                'data' => $field,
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
        $field = Field::find($id);

        if (!$field) {
            return response()->json([
                'success' => false,
                'message' => 'Lapangan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail lapangan berhasil diambil',
            'data' => $field,
        ]);
    }

    public function update(Request $request, $id)
    {
        $field = Field::find($id);

        if (!$field) {
            return response()->json([
                'success' => false,
                'message' => 'Lapangan tidak ditemukan',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:100',
                'type' => 'sometimes|required|in:futsal,padel,badminton',
                'price_per_hour' => 'sometimes|required|integer|min:0',
                'location' => 'nullable|string|max:255',
                'status' => 'sometimes|required|in:available,maintenance',
            ]);

            $field->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Lapangan berhasil diperbarui',
                'data' => $field,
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
        $field = Field::find($id);

        if (!$field) {
            return response()->json([
                'success' => false,
                'message' => 'Lapangan tidak ditemukan',
            ], 404);
        }

        $field->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lapangan berhasil dihapus',
        ]);
    }

    public function bookings(Request $request, $id)
    {
        $field = Field::find($id);

        if (!$field) {
            return response()->json([
                'success' => false,
                'message' => 'Lapangan tidak ditemukan',
            ], 404);
        }

        try {
            $response = Http::withToken($request->bearerToken())
                ->get(env('BOOKING_SERVICE_URL') . '/api/bookings/field/' . $id);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data booking dari BookingService',
                    'booking_service_response' => $response->json(),
                ], $response->status());
            }

            return response()->json([
                'success' => true,
                'message' => 'Jadwal booking lapangan berhasil diambil',
                'field' => $field,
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