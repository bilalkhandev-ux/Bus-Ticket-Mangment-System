@extends('admin.dashboard')

@section('content')
<h2>Schedule List</h2>
<table>
    <tr>
        <th>Bus</th>
        <th>Route</th>
        <th>Date</th>
        <th>Time</th>
        <th>Operating Days</th>
        <th>Actions</th>
    </tr>
    @foreach ($schedules as $schedule)
    <tr>
        <td>{{ $schedule->bus->bus_number }} - {{ $schedule->bus->bus_name }}</td>
        <td>{{ $schedule->route->from }} → {{ $schedule->route->to }}</td>
        <td>{{ $schedule->departure_date }}</td>
        <td>{{ $schedule->departure_time }}</td>
        <td>{{ $schedule->operating_days }}</td>
        <td>
            <form action="{{ route('schedules.edit') }}" method="POST" style="display:inline-block">
                @csrf
                <input type="hidden" name="edit" value="{{ $schedule->id }}">
                <button type="submit">Edit</button>
            </form>

            <form action="{{ route('schedules.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                <input type="hidden" name="delete" value="{{ $schedule->id }}">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection