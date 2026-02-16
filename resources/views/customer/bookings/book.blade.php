@extends('customer.dashboard')

@section('content')
<h2>Book Seat - {{ $schedule->bus->bus_name }}</h2>

<style>
.seats-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
    max-width: 400px;
    margin-top: 20px;
}

.seat-label {
    display: block;
    background-color: #e0e0e0;
    border: 1px solid #ccc;
    text-align: center;
    cursor: pointer;
    border-radius: 5px;
    position: relative;
    transition: background-color 0.3s ease;
}

.seat-label input {
    display: none;
}

/* Change full box when selected */
.seat-label input:checked~.seat-box {
    background-color: #2ecc71;
    color: white;
    font-weight: bold;
}

.seat-box {
    display: block;
    width: 100%;
    height: 100%;
    padding: 5px 0;
}

.seat-disabled {
    background-color: #ccc !important;
    cursor: not-allowed;
    color: #888;
}
</style>

<form method="POST" action="{{ route('bookings.store') }}">
    @csrf
    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

    <div class="seats-container">
        @for ($i = 1; $i <= $totalSeats; $i++) @php $isBooked=in_array($i, $bookedSeats); @endphp <label
            class="seat-label {{ $isBooked ? 'seat-disabled' : '' }}">
            <input type="radio" name="seat_number" value="{{ $i }}" {{ $isBooked ? 'disabled' : '' }}>
            <span class="seat-box">Seat {{ $i }}</span>
            </label>
            @endfor
    </div>

    <br>
    <button type="submit">Confirm Booking</button>
</form>
@endsection