@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="half-content">
    <aside class="sidebar worker-sidebar">
        <ul>
            <li><a href="{{ route('worker.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('worker.tasks') }}">My Tasks</a></li>
            <li><a href="{{ route('worker.routeMap') }}">Route Map</a></li>
            <li><a href="{{ route('worker.reports') }}">Reports</a></li>
            <li><a href="{{ route('worker.profile') }}" class="active">My Profile</a></li>
        </ul>
    </aside>

    <div class="main-content profile-page-content">
        <h1 class="profile-header-title">My Profile & Settings</h1>
        <p class="subtitle profile-header-subtitle">Review and manage your personal and employment information.</p>

        @if(session('success'))
            <div class="alert alert-success profile-success-box">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger profile-error-box">{{ session('error') }}</div>
        @endif

        <div class="profile-container">
            <div class="card profile-summary-card">
                <div class="profile-photo-area">
                    <div class="profile-avatar-placeholder">
                        {{ strtoupper(substr($worker->name, 0, 1)) }}
                    </div>
                    <h2 class="worker-name">{{ $worker->name }}</h2>
                    <p class="worker-role">Collection Worker</p>
                    <hr class="summary-separator">
                    <p class="join-date">Joined: {{ \Carbon\Carbon::parse($worker->created_at)->format('F d, Y') }}</p>
                </div>
            </div>
            
            <div class="card profile-details-card">
                <h2 class="section-title-details">Personal Details</h2>
                
                <div class="detail-list">
                    <div class="detail-item">
                        <span class="detail-label">Employee ID:</span>
                        <span class="detail-value">WRK-{{ $worker->id ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email Address:</span>
                        <span class="detail-value">{{ $worker->email }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone Number:</span>
                        <span class="detail-value">{{ $worker->phone_number ?? 'Not provided' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Assigned Area:</span>
                        <span class="detail-value">{{ $worker->route_area ?? 'Central' }}</span>
                    </div>
                </div>

                <hr class="details-separator">

                <h2 class="section-title-details">Account Management</h2>
                
                <form action="{{ route('worker.profile.update') }}" method="POST" class="update-form"> 
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="new_phone">Update Phone Number:</label>
                        <input type="text" id="new_phone" name="phone_number" class="form-control" value="{{ old('phone_number', $worker->phone_number) }}">
                    </div>
                    
                    <button type="submit" class="profile-update-btn">Save Changes</button>
                    <small class="form-note">Contact HR to update your Name or Email.</small>
                </form>

            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-worker-color: #007bff; /* Blue for worker focus */
        --secondary-color-green: #28a745; /* Green for success/highlight */
        --text-color: #343a40;
        --light-gray: #f8f9fa;
        --border-color: #e9ecef;
    }

    .profile-page-content {
        max-width: 1000px;
    }

    .profile-header-title {
        color: var(--primary-worker-color);
        font-weight: 800;
        margin-bottom: 5px;
    }
    .profile-header-subtitle {
        color: var(--text-color);
        margin-bottom: 30px;
    }

    /* Layout for Profile */
    .profile-container {
        display: grid;
        grid-template-columns: 300px 1fr; /* Fixed width sidebar, flexible content */
        gap: 30px;
    }

    /* Left Card: Summary */
    .profile-summary-card {
        text-align: center;
        padding: 30px 20px;
        background-color: var(--light-gray);
        border: 1px solid var(--border-color);
    }
    .profile-photo-area {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .profile-avatar-placeholder {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: var(--secondary-color-green);
        color: white;
        font-size: 3em;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }
    .worker-name {
        margin: 10px 0 5px 0;
        font-size: 1.5em;
        color: var(--text-color);
    }
    .worker-role {
        color: var(--primary-worker-color);
        font-weight: 600;
        margin: 0;
    }
    .join-date {
        font-size: 0.9em;
        color: #777;
        margin-top: 10px;
    }
    .summary-separator {
        width: 60%;
        border: 0;
        height: 1px;
        background: var(--border-color);
        margin: 20px 0;
    }


    /* Right Card: Details and Form */
    .profile-details-card {
        padding: 30px;
    }
    .section-title-details {
        color: var(--primary-worker-color);
        border-bottom: 2px solid var(--border-color);
        padding-bottom: 5px;
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 1.4em;
    }

    .detail-list {
        margin-bottom: 30px;
    }
    .detail-item {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px dashed var(--border-color);
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: 600;
        color: #555;
        flex: 0 0 150px; /* Fixed width for labels */
    }
    .detail-value {
        color: var(--text-color);
        font-weight: 500;
        flex-grow: 1;
    }

    .details-separator {
        margin: 30px 0;
        border: 0;
        height: 2px;
        background: linear-gradient(to right, #fff, var(--border-color), #fff);
    }

    /* Update Form Styling */
    .update-form .form-group {
        margin-bottom: 15px;
    }
    .update-form label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
    }
    .update-form .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
    }
    .profile-update-btn {
        background-color: var(--secondary-color-green);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s;
        margin-top: 10px;
    }
    .profile-update-btn:hover {
        background-color: #1e7e34;
    }
    .form-note {
        display: block;
        margin-top: 10px;
        font-size: 0.85em;
        color: #777;
    }
</style>
@endsection