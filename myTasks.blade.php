@extends('layouts.app')

@section('title', 'My Collection Tasks')


@section('content')
<div class="half-content">
    <aside class="sidebar worker-sidebar">
    <ul>
        <li><a href="{{ route('worker.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('worker.tasks') }}" class="active">My Tasks</a></li>
        <li><a href="{{ route('worker.routeMap') }}">Route Map</a></li>
        <li><a href="{{ route('worker.reports') }}">Reports</a></li>
        <li><a href="{{ route('worker.profile') }}">My Profile</a></li>
    </ul>
</aside>

<h1>My Collection Tasks</h1>
            <p class="subtitle">Manage all your assigned collection tasks and update their status.</p>

            <!-- ===== TASKS TABLE ===== -->
            <section class="report-table-section">
                <table class="worker-table">
                    <thead>
                        <tr>
                            <th>Task ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Location</th>
                            <th>Waste Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr>
                                <td>{{ $task->id }}</td>
                                <td>{{ $task->date }}</td>
                                <td>{{ $task->customer_name }}</td>
                                <td>{{ $task->location }}</td>
                                <td>{{ $task->waste_type }}</td>
                                <td>{{ $task->status }}</td>
                                <td>
                                    @if($task->status != 'Completed')
                                        <form action="{{ route('worker.tasks.complete', $task->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="complete-btn">Mark Completed</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
</div>
@endsection
