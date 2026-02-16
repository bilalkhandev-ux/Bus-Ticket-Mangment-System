<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .container {
        display: flex;
        height: 100vh;
    }

    .sidebar {
        width: 220px;
        background-color: #2c3e50;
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
        font-size: 14px;
        margin-bottom: 10px;
    }

    .sidebar a {
        color: #ecf0f1;
        text-decoration: none;
        display: block;
        padding: 8px 0;
        font-size: 15px;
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
        background-color: #f0f0f0;
        padding: 25px;
        overflow-y: auto;
    }

    button {
        margin-top: 15px;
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
            <h2><i class="fas fa-user"></i> Customer Panel</h2>

            <div class="section">

                <div class="section-title">📅 Booking</div>
                <a href="{{ route('bookings.index') }}"><i class="fas fa-calendar-check"></i> Book Schedule</a>
                <a href="{{ route('my.bookings') }}"><i class="fas fa-ticket-alt"></i> My Bookings</a>
            </div>

            <div class="section">
                <div class="section-title">🔐 Account</div>
                <a href="{{ route('customer.profile') }}"><i class="fas fa-user-circle"></i> My Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>

            </div>
        </div>

        <div class="content">
            {{-- Customer content will be injected here --}}
            @yield('content')
        </div>
    </div>
</body>

</html>