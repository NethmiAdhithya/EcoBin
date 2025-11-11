@extends('layouts.app')



@section('title', 'Route Planning')





@section('content')

<div class="half-content">

    <aside class="sidebar admin-sidebar">

        <ul>

            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>

            <li><a href="{{ route('admin.routePlanning') }}" class="active">Route Planning</a></li>

            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>

            <li><a href="{{ route('admin.workers') }}">Worker Management</a></li>

            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>

            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>

            <li><a href="{{ route('admin.complains') }}">Complain</a></li>

            <li><a href="{{ route('admin.reports') }}">Reports</a></li>

            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>

        </ul>

    </aside>

    <div class="route-planning-container">

        <h1>Route Planning</h1>



        <!-- Pending Waste Requests List -->

        <div class="pending-requests">

            <h2>Pending Waste Requests</h2>

            <table class="requests-table">

                <thead>

                    <tr>

                        <th>Request ID</th>

                        <th>Location</th>

                        <th>Type</th>

                        <th>Status</th>

                        <th>Assign Worker</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($pendingRequests as $request)

                    <tr>

                        <td>{{ $request->id }}</td>

                        <td>{{ $request->location }}</td>

                        <td>{{ $request->waste_type }}</td>

                        <td>{{ $request->status }}</td>

                        <td>

                            <form action="{{ route('admin.assignWorker', $request->id) }}" method="POST">

                                @csrf

                                <select name="worker_id" required>

                                    <option value="">Select Worker</option>

                                    @foreach($workers as $worker)

                                        <option value="{{ $worker->id }}">{{ $worker->name }}</option>

                                    @endforeach

                                </select>

                                <button type="submit" class="btn-small">Assign</button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>



        <!-- Generate Optimized Route -->

        <div class="generate-route">

            <form action="{{ route('admin.generateRoutes') }}" method="POST">

                @csrf

                <button type="submit" class="btn-primary">Generate Optimized Route</button>

            </form>

        </div>



        <!-- Map View -->

        <div class="map-view">

            <h2>🗺 Map View</h2>

            <div id="map" class="map-container"></div>

        </div>



        <!-- Save & Assign Route -->

        <div class="route-actions">

            <button class="btn-primary">Save Route</button>

            <button class="btn-secondary">Assign to Worker</button>

        </div>

    </div>

</div>





<!-- Leaflet.js -->

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>



<script>

document.addEventListener('DOMContentLoaded', function () {

    // Initialize map

    var map = L.map('map').setView([7.2906, 80.6337], 13); // Kandy center



    // OpenStreetMap tiles

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

        attribution: '&copy; OpenStreetMap contributors'

    }).addTo(map);



    // Pending requests locations

    var locations = @json($locations);



    locations.forEach(function(loc) {

        L.marker([loc.lat, loc.lng])

            .addTo(map)

            .bindPopup('<b>Request ID: ' + loc.id + '</b><br>Location: ' + loc.location + '<br>Waste Type: ' + loc.waste_type);

    });

});

</script>



<style>

.map-container {

    height: 400px;

    width: 100%;

    border-radius: 8px;

    margin-bottom: 30px;

}

</style>



<!-- Styles -->

<style>

.route-planning-container {

    max-width: 1000px;

    margin: auto;

    padding: 20px;

    font-family: Arial, sans-serif;

}



h1 {

    text-align: center;

    margin-bottom: 30px;

}



.pending-requests {

    margin-bottom: 30px;

}



.requests-table {

    width: 100%;

    border-collapse: collapse;

    margin-bottom: 15px;

}



.requests-table th, .requests-table td {

    border: 1px solid #ddd;

    padding: 10px;

    text-align: center;

}



.requests-table th {

    background-color: #f2f2f2;

}



.generate-route {

    text-align: center;

    margin-bottom: 30px;

}



.map-view {

    border: 1px solid #ccc;

    border-radius: 8px;

    padding: 15px;

    margin-bottom: 30px;

}



.map-container {

    height: 300px;

    background-color: #e9ecef;

    border-radius: 4px;

    display: flex;

    align-items: center;

    justify-content: center;

}



.route-actions {

    text-align: center;

    margin-bottom: 50px;

}



.btn-primary {

    background-color: #007bff;

    color: white;

    padding: 10px 18px;

    border: none;

    border-radius: 4px;

    cursor: pointer;

    margin-right: 10px;

}

.btn-primary:hover { background-color: #0056b3; }



.btn-secondary {

    background-color: #28a745;

    color: white;

    padding: 10px 18px;

    border: none;

    border-radius: 4px;

    cursor: pointer;

}

.btn-secondary:hover { background-color: #218838; }



.btn-small {

    background-color: #ffc107;

    color: black;

    padding: 5px 10px;

    border: none;

    border-radius: 4px;

    cursor: pointer;

}

.btn-small:hover { background-color: #e0a800; }

</style>

@endsection