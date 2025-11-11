@extends('layouts.app')

@section('title', 'Request Collection')


@section('content')
<div class="half-content">
<aside class="sidebar customer-sidebar">
    <ul>
        <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
        <li><a href="{{ route('customer.request') }}" class="active">Request Collection</a></li>
        <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
        <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
        <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
        <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
        <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
        <li><a href="{{ route('customer.reports') }}">Reports</a></li>
        <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
    </ul>
</aside>
<h1>Request a New Waste Collection</h1>
<p class="subtitle">Fill in the details below to schedule a new collection.</p>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- ===== REQUEST FORM ===== -->
<form class="request-form" action="{{ route('customer.request.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="wasteType">Waste Type:</label>
        <select id="wasteType" name="wasteType" required>
            <option value="">Select Waste Type</option>
            <option value="Plastic" {{ old('wasteType') == 'Plastic' ? 'selected' : '' }}>Plastic</option>
            <option value="Glass" {{ old('wasteType') == 'Glass' ? 'selected' : '' }}>Glass</option>
            <option value="Organic" {{ old('wasteType') == 'Organic' ? 'selected' : '' }}>Organic</option>
            <option value="Metal" {{ old('wasteType') == 'Metal' ? 'selected' : '' }}>Metal</option>
            <option value="E-waste" {{ old('wasteType') == 'E-waste' ? 'selected' : '' }}>E-waste</option>
        </select>
    </div>

    <div class="form-group">
        <label for="location">Pickup Location:</label>
        <input type="text" id="location" name="location" placeholder="Enter your address" value="{{ old('location') }}" required>
    </div>

    <div class="form-group">
        <label for="preferredDate">Preferred Date:</label>
        <input type="date" id="preferredDate" name="preferredDate" value="{{ old('preferredDate') }}" min="{{ date('Y-m-d') }}">
        <small>Leave blank for earliest available date</small>
    </div>

    <button type="submit" class="submit-btn">Submit Request</button>
</form>

</div>

<style>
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

.alert-danger ul {
    margin: 0;
    padding-left: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-group small {
    color: #6c757d;
    font-size: 12px;
}

.submit-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

.submit-btn:hover {
    background-color: #0056b3;
}
</style>
@endsection