@extends('admin.dashboard')

@section('content')
<h2>Edit Route</h2>

<form action="{{ route('routes.update') }}" method="POST">
    @csrf

    <input type="hidden" name="edit" value="{{ $routedata->id }}">

    <label>From:</label>
    <input type="text" name="from" value="{{ $routedata->from }}" required><br>

    <label>To:</label>
    <input type="text" name="to" value="{{ $routedata->to }}" required><br>

    <label>Distance (in KM):</label>
    <input type="number" name="distance" value="{{ $routedata->distance }}" required><br>

    <label>Stops:</label>
    <textarea name="stops" required>{{ $routedata->stops }}</textarea><br>

    <button type="submit">Update Route</button>
</form>
@endsection