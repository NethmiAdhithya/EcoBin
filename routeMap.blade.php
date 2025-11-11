@extends('layouts.app')

@section('title', 'My Route Map')


@section('content')
<div class="half-content">
    <aside class="sidebar worker-sidebar">
    <ul>
        <li><a href="{{ route('worker.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('worker.tasks') }}">My Tasks</a></li>
        <li><a href="{{ route('worker.routeMap') }}" class="active">Route Map</a></li>
        <li><a href="{{ route('worker.reports') }}">Reports</a></li>
        <li><a href="{{ route('worker.profile') }}">My Profile</a></li>
    </ul>
</aside>
<h1>My Route Map</h1>
            <p class="subtitle">View your assigned route, pickup locations, and scheduled times for today.</p>

            <!-- ===== MAP SECTION ===== -->

            <!-- ===== ROUTE DETAILS TABLE ===== -->
            <section class="report-table-section">
                <h2>Route Details</h2>
                <table class="worker-table">
                    <thead>
                        <tr>
                            <th>Route ID</th>
                            <th>Customer</th>
                            <th>Location</th>
                            <th>Waste Type</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>R101</td>
                            <td>John Perera</td>
                            <td>Kandy Rd</td>
                            <td>Plastic</td>
                            <td>2025-11-01</td>
                            <td>08:30 AM</td>
                            <td>Pending</td>
                        </tr>
                        <tr>
                            <td>R102</td>
                            <td>Jane Silva</td>
                            <td>Main Street</td>
                            <td>Glass</td>
                            <td>2025-11-01</td>
                            <td>09:30 AM</td>
                            <td>Pending</td>
                        </tr>
                        <tr>
                            <td>R103</td>
                            <td>Nimal Fernando</td>
                            <td>Lake Rd</td>
                            <td>Organic</td>
                            <td>2025-11-01</td>
                            <td>10:30 AM</td>
                            <td>Pending</td>
                        </tr>
                        <!-- Additional routes dynamically generated -->
                    </tbody>
                </table>
            </section>
</div>

@endsection
