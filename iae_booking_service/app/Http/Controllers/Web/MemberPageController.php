<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MemberPageController extends Controller
{
    private function getApiErrorMessage($response)
    {
        $message = $response->json('message') ?? 'Terjadi kesalahan.';

        $errors = $response->json('errors');

        if (is_array($errors)) {
            $detailErrors = [];

            foreach ($errors as $field => $fieldErrors) {
                foreach ($fieldErrors as $error) {
                    $detailErrors[] = $error;
                }
            }

            if (!empty($detailErrors)) {
                $message .= ': ' . implode(' ', $detailErrors);
            }
        }

        return $message;
    }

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
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->get(env('MEMBER_SERVICE_URL') . '/api/members');

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return view('members.index', [
                    'members' => [],
                ])->with('error', 'Gagal mengambil data member dari Member Service.');
            }

            $members = collect($response->json('data') ?? []);

            /*
            |--------------------------------------------------------------------------
            | Filter Member
            |--------------------------------------------------------------------------
            | Filter berdasarkan nama, email, phone, atau address.
            */
            if ($request->filled('search')) {
                $search = strtolower($request->search);

                $members = $members->filter(function ($member) use ($search) {
                    return str_contains(strtolower($member['name'] ?? ''), $search)
                        || str_contains(strtolower($member['email'] ?? ''), $search)
                        || str_contains(strtolower($member['phone'] ?? ''), $search)
                        || str_contains(strtolower($member['address'] ?? ''), $search);
                });
            }

            $members = $members->reverse()->values();

            return view('members.index', [
                'members' => $members,
            ]);
        } catch (\Exception $e) {
            return view('members.index', [
                'members' => [],
            ])->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function create()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        return view('members.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->post(env('MEMBER_SERVICE_URL') . '/api/members', $validated);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', $this->getApiErrorMessage($response));
            }

            return redirect()
                ->route('members.ui.index')
                ->with('success', 'Member berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        try {
            $memberResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->get(env('MEMBER_SERVICE_URL') . '/api/members/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($memberResponse)) {
                return $redirect;
            }

            if (!$memberResponse->successful()) {
                return redirect()
                    ->route('members.ui.index')
                    ->with('error', 'Member tidak ditemukan.');
            }

            $member = $memberResponse->json('data');

            $bookings = Booking::where('member_id', $id)
                ->latest()
                ->get()
                ->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'field_name' => $booking->field_name,
                        'field_type' => $booking->field_type,
                        'booking_date' => $booking->booking_date,
                        'start_time' => $booking->start_time,
                        'end_time' => $booking->end_time,
                        'duration' => $booking->duration,
                        'total_price' => $booking->total_price,
                        'status' => $booking->status,
                    ];
                })
                ->toArray();

            return view('members.show', compact('member', 'bookings'));
        } catch (\Exception $e) {
            return redirect()
                ->route('members.ui.index')
                ->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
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
                ->get(env('MEMBER_SERVICE_URL') . '/api/members/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return redirect()
                    ->route('members.ui.index')
                    ->with('error', 'Member tidak ditemukan.');
            }

            $member = $response->json('data');

            return view('members.edit', compact('member'));
        } catch (\Exception $e) {
            return redirect()
                ->route('members.ui.index')
                ->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken(session('token'))
                ->put(env('MEMBER_SERVICE_URL') . '/api/members/' . $id, $validated);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', $response->json('message') ?? 'Gagal memperbarui member.');
            }

            return redirect()
                ->route('members.ui.index')
                ->with('success', 'Member berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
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
                ->delete(env('MEMBER_SERVICE_URL') . '/api/members/' . $id);

            if ($redirect = $this->handleUnauthorizedResponse($response)) {
                return $redirect;
            }

            if (!$response->successful()) {
                return redirect()
                    ->route('members.ui.index')
                    ->with('error', $response->json('message') ?? 'Gagal menghapus member.');
            }

            return redirect()
                ->route('members.ui.index')
                ->with('success', 'Member berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('members.ui.index')
                ->with('error', 'Member Service tidak dapat dihubungi: ' . $e->getMessage());
        }
    }
}
