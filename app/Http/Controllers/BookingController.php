<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Destinasi;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'destinasi_id' => 'required|exists:destinasis,id',
            'jumlah_orang' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $destinasi = Destinasi::findOrFail($request->destinasi_id);
        $totalHarga = $destinasi->harga * $request->jumlah_orang;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'destinasi_id' => $request->destinasi_id,
            'jumlah_orang' => $request->jumlah_orang,
            'tanggal' => $request->tanggal,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking berhasil',
            'booking' => $booking
        ], 201);
    }

    // USER lihat booking sendiri
    public function myBooking(Request $request)
    {
        $bookings = Booking::with('destinasi')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($bookings);
    }
}
