@extends('layouts.app')

@section('title', 'Worker Dashboard')


@section('content')
<style>
    /* Basic styling for chart containers and layout */
    .half-content {
        display: flex; 
        flex-direction: column; /* Allows sidebar and main content to stack if needed */
    }
    .summary-cards {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }
    .charts-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Two columns for charts */
        gap: 20px;
        margin-top: 30px;
        margin-bottom: 30px;
    }
    .card {
        padding: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        background-color: #ffffff;
    }
    .chart-card {
        min-height: 350px; /* Ensure charts have enough height to render */
        display: flex;
        flex-direction: column;
    }
    /* Ensure summary cards have consistent appearance */
    .worker-card h3 {
        margin-top: 0;
        font-size: 1em;
        color: #555;
    }
    .worker-card p {
        font-size: 2em;
        font-weight: bold;
        color: #333;
    }
</style>

<div class="half-content">
    <aside class="sidebar worker-sidebar">
        <ul>
            <li><a href="{{ route('worker.dashboard') }}" class="active">Dashboard</a></li>
            <li><a href="{{ route('worker.tasks') }}">My Tasks</a></li>
            <li><a href="{{ route('worker.routeMap') }}">Route Map</a></li>
            <li><a href="{{ route('worker.reports') }}">Reports</a></li>
            <li><a href="{{ route('worker.profile') }}">My Profile</a></li>
        </ul>
    </aside>
    <div class="main-content"> {{-- Added a wrapper for main content for better layout --}}
        <h1>Welcome, {{ auth()->user()->name }}</h1>
        <p class="subtitle">Manage your collection tasks and routes for today.</p>

        <div class="summary-cards">
            <div class="card worker-card">
                <h3>Pending Collections</h3>
                <p>{{ $pendingCollections ?? 5 }}</p> {{-- Using dynamic variable, fallback to 5 --}}
            </div>
            <div class="card worker-card">
                <h3>Completed Collections</h3>
                <p>{{ $completedCollections ?? 12 }}</p> {{-- Using dynamic variable, fallback to 12 --}}
            </div>
            <div class="card worker-card">
                <h3>Today's Routes</h3>
                <p>{{ $todaysRoutes ?? 3 }}</p> {{-- Using dynamic variable, fallback to 3 --}}
            </div>
        </div>

        <div class="charts-container">
            
            <div class="card chart-card">
                <h3>My Task Status</h3>
                <canvas id="workerTaskStatusChart"></canvas>
            </div>

            <div class="card chart-card">
                <h3>Weekly Collection Volume (KG)</h3>
                <canvas id="workerWeeklyVolumeChart"></canvas>
            </div>

        </div>

        {{-- You can add a section for "Today's Assigned Tasks" here if needed --}}
        <section class="todays-tasks">
            <h2>Today's Tasks</h2>
            {{-- Example: Loop through $todaysTasks if passed from controller --}}
            @if(isset($todaysTasks) && $todaysTasks->count() > 0)
                <ul>
                    @foreach($todaysTasks as $task)
                        <li>Collection of {{ $task->waste_type }} at {{ $task->location }} - Due by {{ \Carbon\Carbon::parse($task->time)->format('h:i A') }}</li>
                    @endforeach
                </ul>
            @else
                <p>No new tasks assigned for today. Enjoy your day!</p>
            @endif
        </section>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // --- Data passed from Laravel (used in summary cards) ---
    // Make sure these variables are actually passed from your controller
    const pendingCollections = parseInt('{{ $pendingCollections ?? 5 }}');
    const completedCollections = parseInt('{{ $completedCollections ?? 12 }}');
    
    // --- Mock Data for Charts (For visualization purposes) ---
    // You'll need to fetch real data for these from your controller
    const mockChartData = {
        // Doughnut Chart Data (Uses dynamic counts for pending/completed)
        taskStatus: {
            labels: ['Completed', 'Pending'],
            data: [completedCollections, pendingCollections] 
        },
        // Bar Chart Mock Data for weekly collections
        weeklyVolume: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            data: [150, 180, 200, 170, 220, 190, 100] // Example volume in KG for each day
        }
    };

    // --- Chart Initialization Functions ---

    // 1. My Task Status Chart (Doughnut)
    const taskStatusCtx = document.getElementById('workerTaskStatusChart');
    if (taskStatusCtx) {
        new Chart(taskStatusCtx, {
            type: 'doughnut',
            data: {
                labels: mockChartData.taskStatus.labels,
                datasets: [{
                    data: mockChartData.taskStatus.data,
                    backgroundColor: [
                        '#4BC0C0', // Completed (Teal)
                        '#FF9F40'  // Pending (Orange)
                    ],
                    borderWidth: 1
                }]
            },
            options: { 
                responsive: true, 
                plugins: { 
                    legend: { position: 'bottom' },
                    title: { display: false }
                } 
            }
        });
    }

    // 2. Weekly Collection Volume Chart (Bar)
    const weeklyVolumeCtx = document.getElementById('workerWeeklyVolumeChart');
    if (weeklyVolumeCtx) {
        new Chart(weeklyVolumeCtx, {
            type: 'bar',
            data: {
                labels: mockChartData.weeklyVolume.labels,
                datasets: [{
                    label: 'Collected (KG)',
                    data: mockChartData.weeklyVolume.data,
                    backgroundColor: 'rgba(75, 192, 192, 0.6)', // Green/Teal
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { display: false },
                    title: { display: true, text: 'Total Waste Collected This Week' }
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        title: { display: true, text: 'Volume (KG)' }
                    } 
                }
            }
        });
    }
</script>
@endsection