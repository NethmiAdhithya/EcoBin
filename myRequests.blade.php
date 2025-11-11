@extends('layouts.app')

@section('title', 'My Collection Requests')


@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}" class="active">My Requests</a></li>
            <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>
    <h1>My Waste Collection Requests</h1>
    <p class="subtitle">Track the status of your waste collection requests.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- ===== REQUEST TABLE ===== -->
    <section class="report-table-section">
        <table class="customer-table">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Date Submitted</th>
                    <th>Waste Type</th>
                    <th>Location</th>
                    <th>Preferred Date</th>
                    <th>Assigned Worker</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($requests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->created_at->format('M d, Y') }}</td>
                    <td>{{ $req->waste_type }}</td>
                    <td>{{ $req->location }}</td>
                    <td>
                        @if($req->preferred_date)
                            {{ \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') }}
                        @else
                            Not specified
                        @endif
                    </td>
                    <td>
                        @if($req->worker)
                            {{ $req->worker->name }}
                        @else
                            Not assigned
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ strtolower($req->status) }}">
                            {{ $req->status }}
                        </span>
                    </td>
                    <td>
                        @if($req->status == 'Pending')
                            <form action="{{ route('customer.request.cancel', $req->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this request?')">Cancel</button>
                            </form>
                        @else
                            <span class="no-action">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">No requests found. <a href="{{ route('customer.request') }}">Make your first request!</a></td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </section>

    <style>
    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-completed {
        background-color: #d1edff;
        color: #0c5460;
    }

    .status-scheduled {
        background-color: #d4edda;
        color: #155724;
    }

    .status-in-progress {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }

    .cancel-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .cancel-btn:hover {
        background-color: #c82333;
    }

    .no-action {
        color: #6c757d;
    }

    .alert {
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    </style>
</div>
@endsection