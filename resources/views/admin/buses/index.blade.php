@extends('admin.dashboard')
@section('content')
<h2>Bus List</h2>
<table>
    <tr>
        <th>Bus Number</th>
        <th>Name</th>
        <th>Type</th>
        <th>Capacity</th>
        <th>Actions</th>
    </tr>
    @foreach ($buses as $bus)
    <tr>
        <td>{{ $bus->bus_number }}</td>
        <td>{{ $bus->bus_name }}</td>
        <td>{{ $bus->type }}</td>
        <td>{{ $bus->capacity }}</td>
        <td>
            <form action="{{ route('buses.edit') }}" method="POST">
                @csrf
                <input type="hidden" name="edit" value="{{ $bus->id }}">
                <button type="submit">Edit</button>
            </form>

            <form action="{{ route('buses.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                <input type="hidden" name="delete" id="delete" value="{{ $bus->id }}">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection