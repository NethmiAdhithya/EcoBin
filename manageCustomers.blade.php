@extends('layouts.app')

@section('title', 'Manage Customers')


@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}" class="active">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}">Worker Management</a></li>
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>

<h1>Manage Customers</h1>
<p class="subtitle">List of registered customers.</p>

<form action="{{ route('admin.customers') }}" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i> Search
    </button>
    @if(request('search'))
        <a href="{{ route('admin.customers') }}" class="btn btn-secondary clear-search">
            <i class="fas fa-times"></i> Clear Search
        </a>
    @endif
</form>
<table class="customer-table">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th></tr>
    </thead>
    <tbody>
@foreach($customers as $c)
        <tr><td>{{ $c->id }}</td><td>{{ $c->name }}</td><td>{{ $c->email }}</td></tr>
        @endforeach
        @if($customers->isEmpty())
            <tr><td colspan="3">No customers found matching your search.</td></tr>
        @endif
    </tbody>
</table>
</div>
@endsection

{{-- 💡 Add Font Awesome for icons if not already included in layouts.app --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> --}}

<style>
/* --- Search Form Styling --- */
.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    align-items: center;
}

.search-form input[type="text"] {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    flex-grow: 1;
    max-width: 300px; /* Limit input width for cleaner look */
}

/* --- Base Button Styling --- */
.btn {
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none; /* For the 'Clear Search' link */
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background-color 0.3s ease, transform 0.1s ease;
}

/* --- Primary (Search) Button: Green Color Scheme --- */
.btn-primary {
    background-color: #2e8b57; /* Sea Green / Primary Color */
    color: white;
}

.btn-primary:hover {
    background-color: #256f46; /* Darker green on hover */
    transform: translateY(-1px);
}

/* --- Secondary (Clear Search) Button: Grey/Red Color Scheme --- */
.btn-secondary {
    background-color: #dc3545; /* Red/Danger Color */
    color: white;
}

.btn-secondary:hover {
    background-color: #c82333; /* Darker red on hover */
    transform: translateY(-1px);
}

/* Specific styling for the clear search button to distinguish it */
.clear-search {
    background-color: #ffc107; /* Yellow/Warning Color */
    color: #333;
}

.clear-search:hover {
    background-color: #e0a800; /* Darker yellow on hover */
}

/* Table Styling (for visual completeness) */
.customer-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    border-radius: 10px;
    overflow: hidden;
}

.customer-table th, .customer-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.customer-table th {
    background-color: #f8fdf9;
    color: #2e8b57;
    font-weight: 700;
}

.customer-table tr:hover {
    background-color: #f0f9f4;
}
</style>