@extends('customer.dashboard')

@section('content')
<h2>Ticket Details</h2>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #ticket,
    #ticket * {
        visibility: visible;
    }

    #ticket {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
    }

    #print-button {
        display: none;
    }
}

.ticket-box {
    background: white;
    padding: 20px;
    border: 1px solid #ccc;
    width: 400px;
    font-family: Arial, sans-serif;
}
</style>

<div id="ticket" class="ticket-box">
    <h3>Bus Ticket</h3>
    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Bus:</strong> {{ $booking->schedule->bus->bus_name }}</p>
    <p><strong>Route:</strong> {{ $booking->schedule->route->from }} → {{ $booking->schedule->route->to }}</p>
    <p><strong>Date:</strong> {{ $booking->schedule->departure_date }}</p>
    <p><strong>Time:</strong> {{ $booking->schedule->departure_time }}</p>
    <p><strong>Seat #:</strong> {{ $booking->seat_number }}</p>
    <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
</div>

<br>

<button id="print-button" onclick="window.print()">🖨️ Print Ticket</button>
@endsection