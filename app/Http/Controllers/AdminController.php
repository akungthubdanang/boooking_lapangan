<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::with('customer')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact('bookings', 'stats'));
    }

    public function checkField(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        $fieldName = $request->get('field_name');

        $query = Booking::with('customer')
            ->whereDate('start_time', $date);

        if ($fieldName) {
            $query->where('field_name', $fieldName);
        }

        $bookings = $query->orderBy('start_time')->get();

        $fields = Booking::distinct()->pluck('field_name')->filter()->values();

        return view('admin.fields', compact('bookings', 'date', 'fieldName', 'fields'));
    }

    public function confirmBooking(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return redirect()->route('admin.dashboard')->with('success', 'Booking confirmed successfully.');
    }

    public function rejectBooking(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('admin.dashboard')->with('success', 'Booking rejected.');
    }

    public function pendingBookings()
    {
        $bookings = Booking::with('customer')
            ->where('status', 'pending')
            ->orderBy('start_time')
            ->get();
        
        return view('admin.pending', compact('bookings'));
    }
}