@extends('layouts.app')

@section('title', 'Worker Profile: ' . $worker->name)

@section('content')
<div class="main-content worker-profile-view">
    <h1>Worker Details: {{ $worker->name }}</h1>
    <p class="subtitle">Comprehensive overview of the worker's profile and recent activities.</p>

    <div class="profile-cards-container">
        <div class="card profile-card">
            <h2>Personal Information</h2>
            <div class="detail-row">
                <strong>Worker ID:</strong> <span>{{ $worker->id }}</span>
            </div>
            <div class="detail-row">
                <strong>Name:</strong> <span>{{ $worker->name }}</span>
            </div>
            <div class="detail-row">
                <strong>Email:</strong> <span>{{ $worker->email }}</span>
            </div>
            <div class="detail-row">
                <strong>Phone:</strong> <span>{{ $worker->phone ?? 'Not provided' }}</span>
            </div>
            <div class="detail-row">
                <strong>Address:</strong> <span>{{ $worker->address }}</span>
            </div>
            <div class="detail-row">
                <strong>Registered Since:</strong> <span>{{ $worker->created_at->format('M d, Y') }}</span>
            </div>
        </div>
        
        <div class="card stat-card">
            <h2>Worker Performance</h2>
            <div class="detail-row large-stat">
                <strong>Total Tasks Completed:</strong> <span>{{ $allTasks->where('status', 'completed')->count() }}</span>
            </div>
            <div class="detail-row large-stat">
                <strong>Total Collections (KG):</strong> <span>{{ number_format($allTasks->sum('weight_kg'), 0) }} KG</span> 
                </div>
            <div class="detail-row">
                <strong>Current Status:</strong> <span class="status-badge assigned">Active</span>
            </div>
            <a href="{{ route('admin.reports', ['worker_id' => $worker->id]) }}" class="btn btn-sm btn-secondary" style="margin-top: 15px;">View Full Report</a>
        </div>
    </div>

    <section class="recent-tasks-section">
        <h2>Recent Assigned Tasks (Last 10)</h2>
        @if($assignedTasks->isEmpty())
            <p>This worker has no recent assigned tasks.</p>
        @else
            <table class="worker-table">
                <thead>
                    <tr>
                        <th>Task ID</th>
                        <th>Customer</th>
                        <th>Waste Type</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignedTasks as $task)
                    <tr>
                        <td>T-{{ $task->id }}</td>
                        <td>{{ $task->customer->name ?? 'N/A' }}</td>
                        <td>{{ $task->waste_type }}</td>
                        <td>{{ \Carbon\Carbon::parse($task->date)->format('Y-m-d') }}</td>
                        <td><span class="status-badge {{ strtolower($task->status) }}">{{ ucfirst($task->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <a href="{{ route('admin.workers') }}" class="btn btn-secondary" style="margin-top: 20px;">← Back to Workers List</a>
</div>

{{-- Basic styling for the view --}}
<style>
    .profile-cards-container {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }
    .profile-card, .stat-card {
        flex: 1;
        padding: 25px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .profile-card h2, .stat-card h2 {
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-top: 0;
    }
    .detail-row {
        padding: 5px 0;
        display: flex;
        justify-content: space-between;
        border-bottom: 1px dotted #eee;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-row strong {
        color: #555;
    }
    .large-stat {
        font-size: 1.2em;
        padding: 10px 0;
    }
    .large-stat span {
        font-weight: bold;
        color: #007bff;
    }
    .status-badge {
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.9em;
        font-weight: bold;
        color: white;
    }
    .status-badge.completed { background-color: #4CAF50; }
    .status-badge.assigned, .status-badge.active { background-color: #2196F3; }
    .status-badge.pending { background-color: #FF9800; }
    
    .worker-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    .worker-table th, .worker-table td {
        padding: 10px;
        text-align: left;
        border: 1px solid #f4f4f4;
    }
    .worker-table th {
        background-color: #006312;
    }
</style>
@endsection