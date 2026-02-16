<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index() {
        $schedules = Schedule::with(['bus', 'route'])->get();
        return view('customer.schedules.index', compact('schedules'));
    }

    public function book(Request $request) {
        $id = $request->book;
        $schedule = Schedule::with(['bus', 'route'])->where('id', $id)->first();
        if (!$schedule) {
            return redirect()->route('bookings.index')->with('error', 'Schedule not found.');
        }
        $bookedSeats = Booking::where('schedule_id', $id)->pluck('seat_number')->toArray();
        $totalSeats = $schedule->bus->capacity;
        return view('customer.bookings.book', compact('schedule', 'bookedSeats', 'totalSeats'));
    }

    public function store(Request $request) {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_number' => 'required',
        ]);
        $alreadyBooked = Booking::where('schedule_id', $request->schedule_id)
            ->where('seat_number', $request->seat_number)
            ->exists();
        if ($alreadyBooked) {
            return redirect()->back()->with('error', 'Seat already booked!');
        }

        $booking = new Booking();
        $booking->user_id = Auth::id();
        $booking->schedule_id = $request->schedule_id;
        $booking->seat_number = $request->seat_number;
        $booking->status = 'pending';
        $booking->save();
        return redirect()->route('my.bookings')->with('success', 'Seat booked successfully!');
    }

    public function myBookings() {
        $bookings = Booking::with(['schedule.bus', 'schedule.route'])
            ->where('user_id', Auth::id())
            ->get();
        return view('customer.bookings.index', compact('bookings'));
    }

    public function cancel(Request $request) {
    $request->validate([
        'cancel' => 'required|exists:bookings,id',
    ]);
    $id = $request->cancel;
    Booking::where('id', $id)
        ->where('user_id', Auth::id())->first()
        ->delete();
    return redirect()->route('my.bookings')->with('success', 'Booking cancelled.');
    }

    public function ticket($id)
    {
        $booking = Booking::with(['schedule.bus', 'schedule.route'])
                    ->where('user_id', auth()->id())
                    ->where('id', $id)
                    ->firstOrFail();

        return view('customer.bookings.ticket', compact('booking'));
    }

}