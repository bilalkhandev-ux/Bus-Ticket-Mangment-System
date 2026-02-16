@extends('admin.dashboard')

@section('content')
<h2>Create New Schedule</h2>

<form action="{{ route('schedules.store') }}" method="POST">
    @csrf

    <label>Bus:</label>
    <select name="bus_id" required>
        <option value="">-- Select Bus --</option>
        @foreach($buses as $bus)
        <option value="{{ $bus->id }}">{{ $bus->bus_number }} ({{ $bus->bus_name }})</option>
        @endforeach
    </select><br>

    <label>Route:</label>
    <select name="route_id" required>
        <option value="">-- Select Route --</option>
        @foreach($routes as $route)
        <option value="{{ $route->id }}">{{ $route->from }} -→ {{ $route->to }}</option>
        @endforeach
    </select><br>

    <label>Departure Date:</label>
    <input type="date" name="departure_date" required><br>

    <label>Departure Time:</label>
    <input type="time" name="departure_time" required><br>

    <label>Operating Days (comma-separated):</label>
    <input type="text" name="operating_days" placeholder="Mon,Tue,Fri" required><br>

    <button type="submit">Create Schedule</button>
</form>
@endsection