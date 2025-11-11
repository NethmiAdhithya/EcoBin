@extends('layouts.app')

@section('title', 'Admin - Customer Complains')

@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}">Worker Management</a></li>
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}" class="active">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1>Customer Complains & Reports</h1>
        <p class="subtitle">Review and manage issues reported by customers regarding bins and collections. **Assign a worker to address pending issues.**</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

        <div class="card">
            @if($complains->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>User</th>
                            <th>Bin ID</th>
                            <th>Issue Type</th>
                            <th>Status</th> 
                            <th>Comments</th>
                            <th>Date</th>
                            <th>Photo</th>
                            <th>Action</th>  
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($complains as $complain)
                        <tr>
                            <td>{{ $complain->id }}</td>
                            <td>{{ $complain->user->name ?? 'N/A' }}</td>
                            <td>{{ $complain->bin_id }}</td>
                            <td><span class="status-badge status-{{ strtolower(str_replace(' ', '-', $complain->issue_type)) }}">{{ $complain->issue_type }}</span></td>
                            <td><span class="status-badge status-{{ strtolower($complain->status ?? 'pending') }}">{{ $complain->status ?? 'Pending' }}</span></td>
                            <td>{{ Str::limit($complain->comments, 50) }}</td>
                            <td>{{ \Carbon\Carbon::parse($complain->created_at)->format('Y-m-d') }}</td>
                            <td>
                            @if($complain->photo_path)
                            <a href="{{ Storage::url($complain->photo_path) }}" target="_blank" class="btn-view-photo">View Photo</a>
                            @else
                                <span class="no-photo">N/A</span>
                            @endif
                            </td>
                            <td>
                                @if (($complain->status ?? 'Pending') == 'Pending')
                                    <form action="{{ route('admin.assignWorkerToComplaint', $complain->id) }}" method="POST" class="assign-form">
                                        @csrf
                                        <select name="worker_id" required>
                                            <option value="">Select Worker</option>
                                            @foreach($workers as $worker)
                                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-small">Assign</button>
                                    </form>
                                @else
                                    <span class="assigned-text">Assigned to: {{ $complain->worker->name ?? 'N/A' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="no-data">No new complaints have been submitted at this time.</p>
            @endif
        </div>
    </div>
</div>

<style>

/* Status Badges */
.status-badge {
 padding: 6px 12px;
 border-radius: 20px;
 font-size: 0.8rem;
 font-weight: 600;
 text-transform: uppercase;
 letter-spacing: 0.3px;
    color: white; 
    display: inline-block;
    min-width: 70px;
    text-align: center;
}

/* NEW Statuses for Assignment Flow */
.status-pending { 
    background: linear-gradient(135deg, #ff9800, #ffb74d); 
}
.status-assigned { 
    background: linear-gradient(135deg, #2e8b57, #34a853); 
}
.status-resolved { 
    background: linear-gradient(135deg, #1e88e5, #64b5f6); 
}

/* Existing Issue Type Statuses */
.status-damaged { background: linear-gradient(135deg, #f44336, #ef5350); }
.status-full { background: linear-gradient(135deg, #ff9800, #ffb74d); }
.status-missing { background: linear-gradient(135deg, #6c757d, #8d99a6); }
.status-wrong-content { background: linear-gradient(135deg, #17a2b8, #4ecdc4); }


/* NEW Worker Assignment Form Styles */
.assign-form {
    display: flex;
    gap: 5px;
    align-items: center;
}
.assign-form select {
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
    font-size: 0.8rem;
    max-width: 100px;
}
.assigned-text {
    font-style: italic;
    color: #2e8b57;
    font-size: 0.85rem;
}
.btn-small { 
    background-color: #ffc107;
    color: black;
    padding: 5px 8px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.75rem; 
}
.btn-small:hover { background-color: #e0a800; }

/* Header Styles */
h1 {
    font-size: 2.2rem;
    color: #2e8b57;
    margin-bottom: 8px;
    font-weight: 700;
}

.subtitle {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 25px;
}

/* Card Container */
.card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    overflow: hidden;
    padding: 0;
}

/* Table Styling */
.data-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.data-table th {
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    padding: 16px 20px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.data-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #e8f5e8;
    font-size: 0.9rem;
    color: #333;
}

.data-table tr:hover {
    background: #f8fdf9;
}

.data-table tr:last-child td {
    border-bottom: none;
}

/* Status Badges */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: rgb(197, 0, 0);
}

.status-damaged {
    background: linear-gradient(135deg, #f44336, #ef5350);
}

.status-full {
    background: linear-gradient(135deg, #ff9800, #ffb74d);
}

.status-missing {
    background: linear-gradient(135deg, #6c757d, #8d99a6);
}

.status-wrong-content {
    background: linear-gradient(135deg, #17a2b8, #4ecdc4);
}

/* Formal View Photo Button */
.btn-view-photo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1e88e5, #64b5f6);
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(30, 136, 229, 0.3);
    min-width: 80px;
    position: relative;
    overflow: hidden;
}

.btn-view-photo::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.3s ease;
}

.btn-view-photo:hover::before {
    left: 100%;
}

.btn-view-photo:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(30, 136, 229, 0.4);
    background: linear-gradient(135deg, #1976d2, #42a5f5);
}

.no-photo {
    color: #999;
    font-style: italic;
    font-size: 0.8rem;
}

/* No Data Message */
.no-data {
    text-align: center;
    padding: 40px 20px;
    color: #666;
    font-size: 1rem;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .data-table th,
    .data-table td {
        padding: 12px 15px;
        font-size: 0.85rem;
    }
    
    h1 {
        font-size: 1.8rem;
    }
    
    .subtitle {
        font-size: 1rem;
    }
    
    .btn-view-photo {
        padding: 5px 10px;
        font-size: 0.7rem;
        min-width: 70px;
    }
}
</style>
@endsection
