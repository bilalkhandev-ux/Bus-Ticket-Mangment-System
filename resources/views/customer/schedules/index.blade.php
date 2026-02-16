@extends('customer.dashboard')
@section('content')
<h2>Available Schedules</h2>

<table>
    <tr>
        <th>Bus</th>
        <th>Route</th>
        <th>Date</th>
        <th>Time</th>
        <th>Action</th>
    </tr>
    @foreach($schedules as $schedule)
    <tr>
        <td>{{ $schedule->bus->bus_name }}</td>
        <td>{{ $schedule->route->from }} → {{ $schedule->route->to }}</td>
        <td>{{ $schedule->departure_date }}</td>
        <td>{{ $schedule->departure_time }}</td>
        <td>
            <form method="POST" action="{{ route('bookings.book') }}">
                @csrf
                <input type="hidden" name="book" value="{{ $schedule->id }}">
                <button type="submit">Book Seat</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection