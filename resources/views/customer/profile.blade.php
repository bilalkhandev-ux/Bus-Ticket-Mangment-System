@extends('customer.dashboard')

@section('content')
<h2>👤 My Profile</h2>

@if(session('success'))
<p style="color: green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('customer.profile.update') }}">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name', $user->name) }}" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email', $user->email) }}" required><br><br>

    <label>New Password:</label><br>
    <input type="password" name="password" placeholder="Leave blank to keep old"><br><br>

    <label>Confirm New Password:</label><br>
    <input type="password" name="password_confirmation"><br><br>

    <button type="submit">Update Profile</button>
</form>
@endsection