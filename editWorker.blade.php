@extends('layouts.app')

@section('title', 'Edit Worker')

@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}" class="active">Worker Management</a></li> {{-- Added active class --}}
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>
    
    <div class="main-content edit-worker-page">
        {{-- Hero Section --}}
        <div class="hero-section">
            <h1 class="hero-title">Edit Worker: {{ $worker->name }}</h1>
            <p class="hero-subtitle">Update the worker's personal and login details.</p>
        </div>

        {{-- Form Card Wrapper --}}
        <div class="form-card-wrapper">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.workers.update', $worker) }}" method="POST" class="worker-form">
                @csrf
                @method('PUT')
                
                <div class="form-section-title">Worker Profile</div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $worker->name) }}" required>
                        @error('name')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $worker->email) }}" required>
                        @error('email')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $worker->phone) }}" placeholder="e.g., +94771234567">
                        @error('phone')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Residential Address</label>
                        <textarea id="address" name="address" placeholder="Enter full residential address" required>{{ old('address', $worker->address) }}</textarea>
                        @error('address')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                {{-- Account Credentials Section (Visually Separated) --}}
                <div class="form-section-title credentials-title">Change Password (Optional)</div>
                
                <div class="credentials-group">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input type="password" id="password" name="password" placeholder="Minimum 8 characters">
                            <small class="form-text-muted">Leave blank to keep the current password.</small>
                            @error('password')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success submit-btn">Update Worker</button>
                    <a href="{{ route('admin.workers') }}" class="btn btn-secondary cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* ----------------------------------
       Layout & Backgrounds
    -----------------------------------*/
    .half-content {
        display: flex;
        width: 100%;
    }

    .main-content {
        flex-grow: 1;
        padding: 30px; 
        background-color: #f4f6f9; /* Subtle light background */
    }

    /* Hero Section Styling (Colorful and Bold) */
    .hero-section {
        background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
        color: white;
        padding: 50px 30px; 
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); 
        text-align: center;
    }

    .hero-title {
        font-size: 3em;
        margin-bottom: 10px;
        font-weight: 800; 
        letter-spacing: 0.5px;
        text-shadow: 1px 1px 3px rgba(255, 255, 255, 0.2);
    }

    .hero-subtitle {
        font-size: 1.2em;
        opacity: 0.95;
        max-width: 800px;
        margin: 0 auto;
    }

    /* Form Card Wrapper */
    .form-card-wrapper {
        background-color: #ffffff;
        padding: 40px; 
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08); 
        border: 1px solid #e9ecef;
    }
    
    /* ----------------------------------
       Form Structure and Inputs (Professional Look)
    -----------------------------------*/
    
    .worker-form .form-row {
        display: flex;
        gap: 40px; 
        margin-bottom: 25px;
    }

    .worker-form .form-group {
        flex: 1;
    }

    .worker-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 700; 
        color: #495057; 
        font-size: 0.9em;
        text-transform: uppercase; 
        letter-spacing: 0.5px;
    }
    
    .worker-form .form-text-muted { /* Custom class for <small> tag */
        display: block;
        margin-top: 5px;
        font-size: 0.85em;
        color: #6c757d;
        font-weight: 500;
    }

    .worker-form input[type="text"],
    .worker-form input[type="email"],
    .worker-form input[type="password"],
    .worker-form textarea {
        width: 100%;
        padding: 14px 15px; 
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 1em;
        color: #343a40;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
        transition: border-color 0.3s, box-shadow 0.3s;
        box-sizing: border-box;
    }

    .worker-form input:focus,
    .worker-form textarea:focus {
        border-color: #28a745; 
        box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2); 
        outline: none;
    }

    .worker-form textarea {
        resize: vertical;
        min-height: 100px; 
    }

    /* Section Title */
    .form-section-title {
        font-size: 1.6em;
        font-weight: 700;
        color: #343a40;
        margin-top: 40px;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid #eef1f5; 
        text-align: left; 
        padding-left: 10px;
    }
    .form-section-title:first-of-type {
        margin-top: 0;
    }
    
    /* Visual grouping for credentials */
    .credentials-title {
        border-bottom: none; /* Remove separator for title immediately above the grouped block */
        margin-bottom: 10px;
    }
    
    .credentials-group {
        background-color: #f7f9fc; /* Very light blue/gray background */
        padding: 30px; 
        border-radius: 12px;
        border: 1px solid #e9ecef;
        margin-bottom: 20px;
    }
    
    /* Error Messages */
    .error-message {
        color: #dc3545; 
        font-weight: 600;
        font-size: 0.8em;
        margin-top: 6px;
    }

    /* ----------------------------------
       Buttons & Actions
    -----------------------------------*/
    .form-actions {
        margin-top: 50px;
        text-align: right; 
        display: flex;
        justify-content: flex-end; 
        gap: 15px;
    }

    .btn {
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 1em;
        font-weight: 700;
        border: none;
        letter-spacing: 0.5px;
    }

    .submit-btn {
        background-color: #28a745; 
        color: white;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.25);
    }

    .submit-btn:hover {
        background-color: #1e7e34; 
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.35);
        transform: translateY(-1px);
    }

    .cancel-btn {
        background-color: #6c757d; 
        color: white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .cancel-btn:hover {
        background-color: #5a6268;
        transform: translateY(-1px);
    }

    /* Alert messages (for success/error messages) */
    .alert {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 500;
        font-size: 1em;
        text-align: center;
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

    /* Adjust sidebar padding to prevent content overflow into main area */
    .sidebar {
        padding-right: 0; 
    }
</style>
@endsection
