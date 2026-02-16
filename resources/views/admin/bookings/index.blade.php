@extends('admin.dashboard')

@section('content')
<h2>All Bookings</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Bus</th>
        <th>Route</th>
        <th>Date</th>
        <th>Time</th>
        <th>Seat</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach ($bookings as $booking)
    <tr>
        <td>{{ $booking->user->name }}</td>
        <td>{{ $booking->schedule->bus->bus_name }}</td>
        <td>{{ $booking->schedule->route->from }} → {{ $booking->schedule->route->to }}</td>
        <td>{{ $booking->schedule->departure_date }}</td>
        <td>{{ $booking->schedule->departure_time }}</td>
        <td>{{ $booking->seat_number }}</td>
        <td>{{ ucfirst($booking->status) }}</td>
        <td>
            @if($booking->status === 'pending')
            <form method="POST" action="{{ route('admin.bookings.confirm') }}" style="display:inline-block;">
                @csrf
                <input type="hidden" name="confirm" value="{{ $booking->id }}">
                <button type="submit">Confirm</button>
            </form>
            @endif

            <form method="POST" action="{{ route('admin.bookings.delete') }}" style="display:inline-block;"
                onsubmit="return confirm('Are you sure?');">
                @csrf
                <input type="hidden" name="delete" value="{{ $booking->id }}">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection