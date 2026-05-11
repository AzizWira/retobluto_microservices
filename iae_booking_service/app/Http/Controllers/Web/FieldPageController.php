<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FieldPageController extends Controller
{
    private function checkLogin()
    {
        if (!session()->has('token')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    private function handleUnauthorizedResponse($response)
    {
        if (in_array($response->status(), [401, 403])) {
            session()->flush();

            return redirect()
                ->route('login')
                ->with('error', 'Sesi login sudah berakhir. Silakan login kembali.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        try {
            $queryParams = [];

            if ($request->filled('type')) {
                $queryParams['type'] = $request->type;
            }

            if ($request->filled('status')) {
                $queryParams['status'] = $request->status;
            }

            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->get(env('FIELD_SERVICE_URL') . '/api/fields', $queryParams);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return view('fields.index', [
                    'fields' => [],
                ])->with('error', 'Gagal mengambil data lapangan dari Field Service.');
            }

            $fields = collect($response->json('data') ?? [])
                ->reverse()
                ->values();

            return view('fields.index', compact('fields'));
        } catch (\Exception $e) {
            return view('fields.index', [
                'fields' => [],
            ])->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function create()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        return view('fields.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:futsal,padel,badminton',
            'price_per_hour' => 'required|integer|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:available,maintenance',
        ]);

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->post(env('FIELD_SERVICE_URL') . '/api/fields', $validated);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', $response->json('message') ?? 'Gagal menambahkan lapangan.');
            }

            return redirect()
                ->route('fields.ui.index')
                ->with('success', 'Lapangan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        try {
            $fieldResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->get(env('FIELD_SERVICE_URL') . '/api/fields/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($fieldResponse)) {
                return $redirect;
            }

            if (!$fieldResponse->successful()) {
                return redirect()
                    ->route('fields.ui.index')
                    ->with('error', 'Lapangan tidak ditemukan.');
            }

            $field = $fieldResponse->json('data');

            $bookings = Booking::where('field_id', $id)
                ->latest()
                ->get()
                ->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'member_name' => $booking->member_name,
                        'booking_date' => $booking->booking_date,
                        'start_time' => $booking->start_time,
                        'end_time' => $booking->end_time,
                        'status' => $booking->status,
                    ];
                })
                ->toArray();

            return view('fields.show', compact('field', 'bookings'));
        } catch (\Exception $e) {
            return redirect()
                ->route('fields.ui.index')
                ->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->get(env('FIELD_SERVICE_URL') . '/api/fields/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return redirect()
                    ->route('fields.ui.index')
                    ->with('error', 'Lapangan tidak ditemukan.');
            }

            $field = $response->json('data');

            return view('fields.edit', compact('field'));
        } catch (\Exception $e) {
            return redirect()
                ->route('fields.ui.index')
                ->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:futsal,padel,badminton',
            'price_per_hour' => 'required|integer|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:available,maintenance',
        ]);

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->put(env('FIELD_SERVICE_URL') . '/api/fields/' . $id, $validated);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', $response->json('message') ?? 'Gagal memperbarui lapangan.');
            }

            return redirect()
                ->route('fields.ui.index')
                ->with('success', 'Lapangan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->delete(env('FIELD_SERVICE_URL') . '/api/fields/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return redirect()
                    ->route('fields.ui.index')
                    ->with('error', $response->json('message') ?? 'Gagal menghapus lapangan.');
            }

            return redirect()
                ->route('fields.ui.index')
                ->with('success', 'Lapangan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('fields.ui.index')
                ->with('error', 'Field Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }
}
