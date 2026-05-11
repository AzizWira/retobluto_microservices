<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBookingCreated;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class BookingPageController extends Controller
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

        $query = Booking::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('booking_date')) {
            $query->where('booking_date', $request->booking_date);
        }

        if ($request->filled('field_type')) {
            $query->where('field_type', $request->field_type);
        }

        $bookings = $query->latest()
            ->get()
            ->reverse()
            ->values();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $token = session('token');

        try {
            $memberResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('MEMBER_SERVICE_URL') . '/api/members');

            if ($redirect = $this->handleUnauthorizedResponse($memberResponse)) {
                return $redirect;
            }

            $fieldResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('FIELD_SERVICE_URL') . '/api/fields');

            if ($redirect = $this->handleUnauthorizedResponse($fieldResponse)) {
                return $redirect;
            }

            if (!$memberResponse->successful()) {
                return redirect()
                    ->route('bookings.ui.index')
                    ->with('error', 'Gagal mengambil data member dari Member Service.');
            }

            if (!$fieldResponse->successful()) {
                return redirect()
                    ->route('bookings.ui.index')
                    ->with('error', 'Gagal mengambil data field dari Field Service.');
            }

            $members = $memberResponse->json('data') ?? [];
            $fields = $fieldResponse->json('data') ?? [];

            return view('bookings.create', compact('members', 'fields'));
        } catch (\Exception $e) {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Service member atau field tidak dapat dihubungi: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'member_id' => 'required|integer',
            'field_id' => 'required|integer',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
        ]);

        $token = session('token');

        try {
            $memberResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('MEMBER_SERVICE_URL') . '/api/members/' . $validated['member_id']);

            if ($redirect = $this->handleUnauthorizedResponse($memberResponse)) {
                return $redirect;
            }

            if (!$memberResponse->successful()) {
                return back()
                    ->withInput()
                    ->with('error', 'Member tidak valid atau tidak ditemukan.');
            }

            $fieldResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('FIELD_SERVICE_URL') . '/api/fields/' . $validated['field_id']);

            if ($redirect = $this->handleUnauthorizedResponse($fieldResponse)) {
                return $redirect;
            }

            if (!$fieldResponse->successful()) {
                return back()
                    ->withInput()
                    ->with('error', 'Lapangan tidak valid atau tidak ditemukan.');
            }

            $member = $memberResponse->json('data');
            $field = $fieldResponse->json('data');

            if (!$member || !$field) {
                return back()
                    ->withInput()
                    ->with('error', 'Data member atau lapangan tidak valid.');
            }

            if (($field['status'] ?? null) !== 'available') {
                return back()
                    ->withInput()
                    ->with('error', 'Lapangan sedang tidak tersedia.');
            }

            $duration = $this->calculateDuration(
                $validated['start_time'],
                $validated['end_time']
            );

            if ($duration === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Jam selesai harus lebih besar dari jam mulai dan durasi minimal 1 jam.');
            }

            if ($this->hasScheduleConflict(
                $validated['field_id'],
                $validated['booking_date'],
                $validated['start_time'],
                $validated['end_time']
            )) {
                return back()
                    ->withInput()
                    ->with('error', 'Lapangan sudah dibooking pada jadwal tersebut.');
            }

            $booking = Booking::create([
                'member_id' => $member['id'],
                'member_name' => $member['name'],

                'field_id' => $field['id'],
                'field_name' => $field['name'],
                'field_type' => $field['type'],

                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],

                'duration' => $duration,
                'price_per_hour' => $field['price_per_hour'],
                'total_price' => $duration * $field['price_per_hour'],
                'status' => 'booked',
            ]);

            ProcessBookingCreated::dispatch($booking->id);

            return redirect()
                ->route('bookings.ui.index')
                ->with('success', 'Booking berhasil dibuat.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat booking: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Booking tidak ditemukan.');
        }

        return view('bookings.show', compact('booking'));
    }

    public function cancel($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Booking tidak ditemukan.');
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('bookings.ui.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    public function finish($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Booking tidak ditemukan.');
        }

        $booking->update([
            'status' => 'finished',
        ]);

        return redirect()
            ->route('bookings.ui.index')
            ->with('success', 'Booking berhasil diselesaikan.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Booking tidak ditemukan.');
        }

        if ($booking->status !== 'cancelled') {
            return redirect()
                ->route('bookings.ui.index')
                ->with('error', 'Booking hanya dapat dihapus jika status sudah cancelled.');
        }

        $booking->delete();

        return redirect()
            ->route('bookings.ui.index')
            ->with('success', 'Booking berhasil dihapus.');
    }

    private function calculateDuration($startTime, $endTime)
    {
        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);

        if ($end->lessThanOrEqualTo($start)) {
            return false;
        }

        $duration = $start->diffInHours($end);

        if ($duration < 1) {
            return false;
        }

        return $duration;
    }

    private function hasScheduleConflict($fieldId, $bookingDate, $startTime, $endTime)
    {
        return Booking::where('field_id', $fieldId)
            ->where('booking_date', $bookingDate)
            ->where('status', 'booked')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })
            ->exists();
    }
}
