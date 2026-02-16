<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .container {
        display: flex;
        height: 100vh;
    }

    .sidebar {
        width: 220px;
        background-color: #2d3436;
        color: white;
        padding: 20px;
    }

    .sidebar h2 {
        font-size: 20px;
        margin-bottom: 20px;
    }

    .sidebar .section {
        margin-bottom: 20px;
    }

    .sidebar .section-title {
        font-weight: bold;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .sidebar a {
        color: #dfe6e9;
        text-decoration: none;
        display: block;
        padding: 6px 0;
        font-size: 14px;
    }

    .sidebar a i {
        margin-right: 8px;
    }

    .sidebar a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .content {
        flex-grow: 1;
        background-color: #f1f2f6;
        padding: 25px;
        overflow-y: auto;
    }

    button {
        margin-top: 10px;
        padding: 8px 12px;
        background-color: #e74c3c;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    button:hover {
        background-color: #c0392b;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <h2><i class="fas fa-user-shield"></i> Admin Panel</h2>

            <div class="section">
                <a href="{{ route('buses.index') }}"><i class="fas fa-bus"></i> All Buses</a>
                <a href="{{ route('buses.create') }}"><i class="fas fa-plus-circle"></i> Add New Bus</a>
            </div>

            <div class="section">
                <a href="{{ route('routes.index') }}"><i class="fas fa-road"></i> All Routes</a>
                <a href="{{ route('routes.create') }}"><i class="fas fa-plus-circle"></i> Add New Route</a>
            </div>

            <div class="section">
                <a href="{{ route('schedules.index') }}"><i class="fas fa-calendar-alt"></i> All Schedules</a>
                <a href="{{ route('schedules.create') }}"><i class="fas fa-plus-circle"></i> Add Schedule</a>
            </div>

            <div class="section">
                <div class="section-title">Booking</div>
                <a href="{{ route('admin.bookings') }}"><i class="fas fa-ticket-alt"></i> Manage Bookings</a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>
</body>

</html>