@extends('admin.dashboard')

@section('content')
<h2>Edit Schedule</h2>

<form action="{{ route('schedules.update') }}" method="POST">
    @csrf

    <input type="hidden" name="edit" value="{{ $schedules->id }}">

    <label>Bus:</label>
    <select name="bus_id" required>
        @foreach($buses as $bus)
        <option value="{{ $bus->id }}" {{ $bus->id == $schedules->bus_id ? 'selected' : '' }}>
            {{ $bus->bus_number }} ({{ $bus->bus_name }})
        </option>
        @endforeach
    </select><br>

    <label>Route:</label>
    <select name="route_id" required>
        @foreach($routes as $route)
        <option value="{{ $route->id }}" {{ $route->id == $schedules->route_id ? 'selected' : '' }}>
            {{ $route->from }} → {{ $route->to }}
        </option>
        @endforeach
    </select><br>

    <label>Departure Date:</label>
    <input type="date" name="departure_date" value="{{ $schedules->departure_date }}" required><br>

    <label>Departure Time:</label>
    <input type="time" name="departure_time" value="{{ $schedules->departure_time }}" required><br>

    <label>Operating Days:</label>
    <input type="text" name="operating_days" value="{{ $schedules->operating_days }}" required><br>

    <button type="submit">Update Schedule</button>
</form>
@endsection