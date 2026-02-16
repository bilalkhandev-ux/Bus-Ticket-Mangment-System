@extends('admin.dashboard')

@section('content')
<h2>Add New Route</h2>

<form action="{{ route('routes.store') }}" method="POST">
    @csrf

    <label>From:</label>
    <input type="text" name="from" placeholder="Start Location" required><br>

    <label>To:</label>
    <input type="text" name="to" placeholder="Destination" required><br>

    <label>Distance (in KM):</label>
    <input type="number" name="distance" placeholder="Distance" required><br>

    <label>Stops (comma-separated):</label>
    <textarea name="stops" placeholder="Stop1, Stop2, Stop3" required></textarea><br>

    <button type="submit">Add Route</button>
</form>
@endsection