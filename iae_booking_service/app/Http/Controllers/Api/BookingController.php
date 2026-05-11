<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Jobs\ProcessBookingCreated;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('booking_date')) {
            $query->where('booking_date', $request->booking_date);
        }

        if ($request->has('field_type')) {
            $query->where('field_type', $request->field_type);
        }

        $bookings = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data booking berhasil diambil',
            'data' => $bookings,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'member_id' => 'required|integer',
                'field_id' => 'required|integer',
                'booking_date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i',
            ]);

            $token = $request->bearerToken();

            $member = $this->getMemberFromService($validated['member_id'], $token);
            if (!$member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member tidak valid atau tidak ditemukan',
                ], 404);
            }

            $field = $this->getFieldFromService($validated['field_id'], $token);
            if (!$field) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan tidak valid atau tidak ditemukan',
                ], 404);
            }

            if ($field['status'] !== 'available') {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan sedang tidak tersedia',
                ], 400);
            }

            $duration = $this->calculateDuration(
                $validated['start_time'],
                $validated['end_time']
            );

            if ($duration === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jam selesai harus lebih besar dari jam mulai dan durasi minimal 1 jam',
                ], 422);
            }

            if (
                $this->hasScheduleConflict(
                    $validated['field_id'],
                    $validated['booking_date'],
                    $validated['start_time'],
                    $validated['end_time']
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan sudah dibooking pada jadwal tersebut',
                ], 409);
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

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil dibuat',
                'data' => $booking,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat booking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail booking berhasil diambil',
            'data' => $booking,
        ]);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'member_id' => 'sometimes|required|integer',
                'field_id' => 'sometimes|required|integer',
                'booking_date' => 'sometimes|required|date',
                'start_time' => 'sometimes|required|date_format:H:i',
                'end_time' => 'sometimes|required|date_format:H:i',
                'status' => 'sometimes|required|in:booked,cancelled,finished',
            ]);

            $token = $request->bearerToken();

            $newMemberId = $validated['member_id'] ?? $booking->member_id;
            $newFieldId = $validated['field_id'] ?? $booking->field_id;

            $member = $this->getMemberFromService($newMemberId, $token);

            if (!$member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member tidak valid atau tidak ditemukan',
                ], 404);
            }

            $field = $this->getFieldFromService($newFieldId, $token);

            if (!$field) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan tidak valid atau tidak ditemukan',
                ], 404);
            }

            if ($field['status'] !== 'available') {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan sedang tidak tersedia',
                ], 400);
            }

            $newDate = $validated['booking_date'] ?? $booking->booking_date;
            $newStart = $validated['start_time'] ?? \Carbon\Carbon::parse($booking->start_time)->format('H:i');
            $newEnd = $validated['end_time'] ?? \Carbon\Carbon::parse($booking->end_time)->format('H:i');

            $duration = $this->calculateDuration($newStart, $newEnd);

            if ($duration === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jam selesai harus lebih besar dari jam mulai dan durasi minimal 1 jam',
                ], 422);
            }

            if (
                $this->hasScheduleConflict(
                    $newFieldId,
                    $newDate,
                    $newStart,
                    $newEnd,
                    $booking->id
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapangan sudah dibooking pada jadwal tersebut',
                ], 409);
            }

            $booking->update([
                'member_id' => $member['id'],
                'member_name' => $member['name'],

                'field_id' => $field['id'],
                'field_name' => $field['name'],
                'field_type' => $field['type'],

                'booking_date' => $newDate,
                'start_time' => $newStart,
                'end_time' => $newEnd,

                'duration' => $duration,
                'price_per_hour' => $field['price_per_hour'],
                'total_price' => $duration * $field['price_per_hour'],

                'status' => $validated['status'] ?? $booking->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil diperbarui',
                'data' => $booking,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui booking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function cancel($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibatalkan',
            'data' => $booking,
        ]);
    }

    public function finish($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        $booking->update([
            'status' => 'finished',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil diselesaikan',
            'data' => $booking,
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        if ($booking->status !== 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking hanya dapat dihapus jika status sudah cancelled',
            ], 400);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dihapus',
        ]);
    }

    public function byMember($memberId)
    {
        $bookings = Booking::where('member_id', $memberId)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data booking berdasarkan member berhasil diambil',
            'data' => $bookings,
        ]);
    }

    public function byField($fieldId)
    {
        $bookings = Booking::where('field_id', $fieldId)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data booking berdasarkan lapangan berhasil diambil',
            'data' => $bookings,
        ]);
    }

    public function byDate($date)
    {
        $bookings = Booking::where('booking_date', $date)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data booking berdasarkan tanggal berhasil diambil',
            'data' => $bookings,
        ]);
    }

    private function getMemberFromService($memberId, $token)
    {
        $response = Http::withToken($token)
            ->get(env('MEMBER_SERVICE_URL') . '/api/members/' . $memberId);

        if (!$response->successful()) {
            return null;
        }

        return $response->json('data');
    }

    private function getFieldFromService($fieldId, $token)
    {
        $response = Http::withToken($token)
            ->get(env('FIELD_SERVICE_URL') . '/api/fields/' . $fieldId);

        if (!$response->successful()) {
            return null;
        }

        return $response->json('data');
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

    private function hasScheduleConflict($fieldId, $bookingDate, $startTime, $endTime, $ignoreBookingId = null)
    {
        $query = Booking::where('field_id', $fieldId)
            ->where('booking_date', $bookingDate)
            ->where('status', 'booked')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            });

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return $query->exists();
    }
}
