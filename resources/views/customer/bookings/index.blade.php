@extends('customer.dashboard')

@section('content')
<h2>My Bookings</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Bus</th>
        <th>Route</th>
        <th>Date</th>
        <th>Time</th>
        <th>Type</th>
        <th>Seat</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($bookings as $booking)
    <tr>
        <td>{{ $booking->schedule->bus->bus_name }}</td>
        <td>{{ $booking->schedule->route->from }} → {{ $booking->schedule->route->to }}</td>
        <td>{{ $booking->schedule->departure_date }}</td>
        <td>{{ $booking->schedule->departure_time }}</td>
        <td>{{ $booking->schedule->bus->type }}</td>
        <td>{{ $booking->seat_number }}</td>
        <td>{{ ucfirst($booking->status) }}</td>
        <td>
            <form method="POST" action="{{ route('bookings.cancel') }}" style="display:inline-block;">
                @csrf
                <input type="hidden" name="cancel" value="{{ $booking->id }}">
                <button type="submit">Cancel</button>
            </form>

            @if($booking->status === 'confirmed')
            <a href="{{ route('bookings.ticket', $booking->id) }}" style="margin-left: 10px;">Print Ticket</a>
            @endif
        </td>
    </tr>
    @endforeach
</table>
@endsection