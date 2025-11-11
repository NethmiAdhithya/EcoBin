@extends('layouts.app')

@section('title', 'My Reports')

@section('content')
<div class="half-content">
    <aside class="sidebar worker-sidebar">
    <ul>
        <li><a href="{{ route('worker.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('worker.tasks') }}">My Tasks</a></li>
        <li><a href="{{ route('worker.routeMap') }}">Route Map</a></li>
        <li><a href="{{ route('worker.reports') }}" class="active">Reports</a></li>
        <li><a href="{{ route('worker.profile') }}">My Profile</a></li>
    </ul>
</aside>
<div class="main-content">
    <h1>My Reports</h1>
    <p class="subtitle">View your task completion summary and download reports.</p>

    <div class="summary-cards">
        <div class="card worker-card">
            <h3>Total Tasks</h3>
            <p>{{ $totalTasks }}</p>
        </div>
        <div class="card worker-card">
            <h3>Completed Collections</h3>
            <p>{{ $completedTasks }}</p>
        </div>
        <div class="card worker-card">
            <h3>Pending Tasks</h3>
            <p>{{ $pendingTasks }}</p>
        </div>
    </div>

    <section class="report-download">
        <h2>Filter Task History</h2>
        
        <form method="GET" action="{{ route('worker.reports') }}" id="report-form">
            <div class="filter-controls">
                
                {{-- Date From Filter --}}
                <div class="filter-group">
                    <label for="date_from">Date From:</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="filter-input">
                </div>
                
                {{-- Date To Filter --}}
                <div class="filter-group">
                    <label for="date_to">Date To:</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="filter-input">
                </div>

                {{-- Status Filter --}}
                <div class="filter-group">
                    <label for="status_filter">Status:</label>
                    <select name="status_filter" id="status_filter" class="filter-input">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status_filter') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="assigned" {{ request('status_filter') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="completed" {{ request('status_filter') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="filter-group">
                    <button type="submit" class="download-btn filter-btn">Apply Filter</button>
                    @if(request()->filled('date_from') || request()->filled('date_to') || request()->filled('status_filter'))
                        <a href="{{ route('worker.reports') }}" class="reset-link">Reset Filters</a>
                    @endif
                </div>
            </div>
            
            <hr style="margin: 20px 0;">
            
        </form>
    </section>

    <section class="report-table-section">
        <h2>Task History (Filtered)</h2>
        <table class="worker-table">
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Location</th>
                    <th>Waste Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>#{{ $task->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($task->date)->format('Y-m-d') }}</td>
                    {{-- Assuming you have a relationship named 'customer' on the Task model --}}
                    <td>{{ $task->customer->name ?? 'N/A' }}</td> 
                    <td>{{ $task->location }}</td>
                    <td>{{ $task->waste_type }}</td>
                    <td>
                        <span class="status-badge status-{{ strtolower($task->status) }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No tasks found matching the filters.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
</div>

<style>
/* --- NEW FILTER STYLES --- */
.filter-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: flex-end;
    margin-bottom: 20px;
}
.filter-group {
    display: flex;
    flex-direction: column;
}
.filter-group label {
    font-weight: 600;
    margin-bottom: 5px;
    color: #555;
    font-size: 0.9em;
}
.filter-input {
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    min-width: 150px;
}
.filter-btn {
    background-color: #4BC0C0 !important; /* Teal */
    margin-right: 10px !important;
    padding: 10px 20px !important;
}
.filter-btn:hover {
    background-color: #3aa3a3 !important;
}
.reset-link {
    color: #dc3545;
    text-decoration: none;
    font-size: 0.9em;
    padding: 10px 0;
    display: inline-block;
    vertical-align: middle;
}
.reset-link:hover {
    text-decoration: underline;
}

/* --- DOWNLOAD BUTTON STYLES (Existing/Refined) --- */
.download-btn {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    margin-right: 10px;
    font-size: 14px;
    transition: background-color 0.2s;
}

.download-btn:hover {
    background-color: #218838;
}

/* Add custom colors for download buttons if desired */
.download-pdf {
    background-color: #dc3545; 
}
.download-csv {
    background-color: #007bff; 
}

.report-download {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin: 30px 0;
}

.report-download h2 {
    margin-top: 0;
    color: #333;
}
</style>
@endsection