<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use App\Models\Destinasi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 📊 DASHBOARD ADMIN
    public function dashboard()
    {
        $totalUser = User::count();
        $totalDestinasi = Destinasi::count();
        $totalBooking = Booking::count();

        $bookingPending = Booking::where('status', 'pending')->count();
        $bookingApproved = Booking::where('status', 'approved')->count();
        $bookingRejected = Booking::where('status', 'rejected')->count();

        $totalPendapatan = Booking::where('status', 'approved')
            ->sum('total_harga');

        return response()->json([
            'message' => 'Dashboard admin',
            'data' => [
                'total_user' => $totalUser,
                'total_destinasi' => $totalDestinasi,
                'total_booking' => $totalBooking,
                'booking_pending' => $bookingPending,
                'booking_approved' => $bookingApproved,
                'booking_rejected' => $bookingRejected,
                'total_pendapatan' => $totalPendapatan,
            ]
        ]);
    }

    // 📋 SEMUA BOOKING
    public function bookings()
    {
        $bookings = Booking::with(['user', 'destinasi'])
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Semua booking',
            'data' => $bookings
        ]);
    }

    // ✅ APPROVE BOOKING
    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking sudah diproses'
            ], 400);
        }

        $booking->update([
            'status' => 'approved'
        ]);

        return response()->json([
            'message' => 'Booking berhasil di-approve',
            'booking' => $booking
        ]);
    }

    // ❌ REJECT BOOKING
    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking sudah diproses'
            ], 400);
        }

        $booking->update([
            'status' => 'rejected'
        ]);

        return response()->json([
            'message' => 'Booking berhasil di-reject',
            'booking' => $booking
        ]);
    }
}
