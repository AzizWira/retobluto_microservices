<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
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

    public function index()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $token = session('token');

        $totalBookings = Booking::count();
        $bookedBookings = Booking::where('status', 'booked')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();
        $finishedBookings = Booking::where('status', 'finished')->count();

        $totalMembers = 0;
        $totalFields = 0;

        try {
            $memberResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('MEMBER_SERVICE_URL') . '/api/members');

            if ($redirect = $this->handleUnauthorizedResponse($memberResponse)) {
                return $redirect;
            }

            if ($memberResponse->successful()) {
                $totalMembers = count($memberResponse->json('data') ?? []);
            }
        } catch (\Exception $e) {
            $totalMembers = 0;
        }

        try {
            $fieldResponse = Http::timeout(30)
                ->connectTimeout(5)
                ->withToken($token)
                ->get(env('FIELD_SERVICE_URL') . '/api/fields');

            if ($redirect = $this->handleUnauthorizedResponse($fieldResponse)) {
                return $redirect;
            }

            if ($fieldResponse->successful()) {
                $totalFields = count($fieldResponse->json('data') ?? []);
            }
        } catch (\Exception $e) {
            $totalFields = 0;
        }

        $latestActiveBookings = Booking::where('status', 'booked')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'totalBookings',
            'bookedBookings',
            'cancelledBookings',
            'finishedBookings',
            'totalMembers',
            'totalFields',
            'latestActiveBookings'
        ));
    }
}
