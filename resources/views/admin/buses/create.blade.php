@extends('admin.dashboard')

@section('content')
<h2>Add a New Bus</h2>
<form action="{{ route('buses.store') }}" method="POST">
    @csrf

    <label>Bus Number:</label>
    <input type="text" name="bus_number" placeholder="Bus Number" required><br>

    <label>Bus Name:</label>
    <input type="text" name="bus_name" placeholder="Bus Name" required><br>

    <label>Bus Type:</label>
    <select name="type" required>
        <option value="">-- Select Type --</option>
        <option value="Business Class">Business Class</option>
        <option value="Executive">Executive</option>
        <option value="Economy">Economy</option>
    </select><br>

    <label>Capacity:</label>
    <input type="number" name="capacity" placeholder="Capacity" required><br>

    <button type="submit">Add Bus</button>
</form>
@endsection