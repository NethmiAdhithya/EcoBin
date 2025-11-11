@extends('layouts.app')

@section('title', 'Collection Routes')

@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}" class="active">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
            <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>
    <h1>My Waste Collection Routes</h1>
    <p class="subtitle">View your assigned route, pickup locations, and scheduled times.</p>

    <!-- ===== ROUTE TABLE ===== -->
    <section class="report-table-section">
        <table class="customer-table">
            <thead>
                <tr>
                    <th>Route ID</th>
                    <th>Worker</th>
                    <th>Pickup Location</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Sample data - replace with actual data from your database
                    $routes = [
                        ['id' => 'R101', 'worker' => 'Sam Perera', 'location' => 'Kandy Rd', 'date' => '2025-11-01', 'time' => '08:30 AM', 'status' => 'Scheduled'],
                        ['id' => 'R102', 'worker' => 'Niroshan Silva', 'location' => 'Main Street', 'date' => '2025-11-01', 'time' => '09:30 AM', 'status' => 'Scheduled'],
                        ['id' => 'R103', 'worker' => 'Kasun Kumara', 'location' => 'Galle Face Circuit', 'date' => '2025-11-01', 'time' => '10:00 AM', 'status' => 'Completed'],
                        ['id' => 'R104', 'worker' => 'Amali Fernando', 'location' => 'Dehiwala Beach Road', 'date' => '2025-11-02', 'time' => '07:00 AM', 'status' => 'Scheduled'],
                        ['id' => 'R105', 'worker' => 'Sam Perera', 'location' => 'Borella Cross Road', 'date' => '2025-11-02', 'time' => '11:00 AM', 'status' => 'Assigned'],
                        ['id' => 'R106', 'worker' => 'Niroshan Silva', 'location' => 'Wattala Housing Complex', 'date' => '2025-11-03', 'time' => '08:45 AM', 'status' => 'Completed'],
                        ['id' => 'R107', 'worker' => 'Kasun Kumara', 'location' => 'Ratnapura City Center', 'date' => '2025-11-03', 'time' => '13:00 PM', 'status' => 'Scheduled'],
                        ['id' => 'R108', 'worker' => 'Amali Fernando', 'location' => 'Jaffna Temple Street', 'date' => '2025-11-04', 'time' => '09:00 AM', 'status' => 'Assigned'],
                        ['id' => 'R109', 'worker' => 'Sam Perera', 'location' => 'Nuwara Eliya Tea Estate', 'date' => '2025-11-04', 'time' => '10:30 AM', 'status' => 'Scheduled'],
                        ['id' => 'R110', 'worker' => 'Niroshan Silva', 'location' => 'Matara Beach Strip', 'date' => '2025-11-05', 'time' => '07:30 AM', 'status' => 'Completed'],
                        ['id' => 'R111', 'worker' => 'Kasun Kumara', 'location' => 'Moratuwa University Area', 'date' => '2025-11-05', 'time' => '14:00 PM', 'status' => 'Scheduled'],
                        ['id' => 'R112', 'worker' => 'Amali Fernando', 'location' => 'Piliyandala Town Center', 'date' => '2025-11-06', 'time' => '08:00 AM', 'status' => 'Assigned'],
                    ];
                @endphp
                
                @foreach($routes as $route)
                <tr>
                    <td>{{ $route['id'] }}</td>
                    <td>{{ $route['worker'] }}</td>
                    <td>{{ $route['location'] }}</td>
                    <td>{{ $route['date'] }}</td>
                    <td>{{ $route['time'] }}</td>
                    <td>
                        <span class="status-badge status-{{ strtolower($route['status']) }}">
                            {{ $route['status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
                
                @if(count($routes) === 0)
                <tr>
                    <td colspan="6" style="text-align: center;">No assigned routes found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </section>

    <!-- ===== MAP PLACEHOLDER ===== -->
    <div class="map-placeholder">
        🗺 Map Preview (Assigned route will display here)
    </div>

    <style>
    .map-placeholder {
        background-color: #f8f9fa;
        border: 2px dashed #dee2e6;
        padding: 60px 20px;
        text-align: center;
        border-radius: 8px;
        margin-top: 30px;
        color: #6c757d;
        font-size: 18px;
    }
    </style>
</div>
@endsection