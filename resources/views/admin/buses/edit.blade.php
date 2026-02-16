@extends('admin.dashboard')

@section('content')
<h2>Edit Bus</h2>

<form action="{{ route('buses.update') }}" method="POST">
    @csrf

    <input type="hidden" name="edit" id='edit' value="{{ $busdata->id }}">



    <label>Bus Number:</label>
    <input type="text" name="bus_number" value="{{ $busdata->bus_number }}" required><br>

    <label>Bus Name:</label>
    <input type="text" name="bus_name" value="{{ $busdata->bus_name }}" required><br>

    <label>Bus Type:</label>
    <select name="type" required>
        <option value="Business Class" {{ $busdata->type == 'Business Class' ? 'selected' : '' }}>Business Class
        </option>
        <option value="Executive" {{ $busdata->type == 'Executive' ? 'selected' : '' }}>Executive</option>
        <option value="Economy" {{ $busdata->type == 'Economy' ? 'selected' : '' }}>Economy</option>
    </select><br>

    <label>Capacity:</label>
    <input type="number" name="capacity" value="{{ $busdata->capacity }}" required><br>

    <button type="submit">Update Bus</button>
</form>
@endsection