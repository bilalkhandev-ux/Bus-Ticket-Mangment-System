@extends('admin.dashboard')

@section('content')
<h2>Route List</h2>
<a href="{{ route('routes.create') }}">Add New Route</a>

<table>
    <tr>
        <th>From</th>
        <th>To</th>
        <th>Distance (KM)</th>
        <th>Stops</th>
        <th>Actions</th>
    </tr>
    @foreach ($routes as $route)
    <tr>
        <td>{{ $route->from }}</td>
        <td>{{ $route->to }}</td>
        <td>{{ $route->distance }}</td>
        <td>{{ $route->stops }}</td>
        <td>
            <form action="{{ route('routes.edit') }}" method="POST" style="display:inline-block">
                @csrf
                <input type="hidden" name="edit" value="{{ $route->id }}">
                <button type="submit">Edit</button>
            </form>

            <form action="{{ route('routes.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')"
                style="display:inline-block">
                @csrf
                <input type="hidden" name="delete" value="{{ $route->id }}">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection