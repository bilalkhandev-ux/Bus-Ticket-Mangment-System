<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminBookingController extends Controller
{
    public function index() {
        $bookings = Booking::with(['user', 'schedule.bus', 'schedule.route'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function confirm(Request $request) {
        $id = $request->confirm;
        $booking = Booking::where('id', $id)->first();
        if ($booking !== null) {
            $booking->status = 'confirmed';
            $booking->update();
            return redirect()->route('admin.bookings')->with('success', 'Booking confirmed successfully.');
        } else {
            return redirect()->route('admin.bookings')->with('error', 'Booking not found.');
        }
    }

    public function destroy(Request $request) {
        $id = $request->delete;
        $booking = Booking::where('id', $id)->first();
        if ($booking !== null) {
            $booking->delete();
            return redirect()->route('admin.bookings')->with('success', 'Booking deleted successfully.');
        } else {
            return redirect()->route('admin.bookings')->with('error', 'Booking not found.');
        }
    }
}