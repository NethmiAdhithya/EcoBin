@extends('layouts.app')

@section('title', 'Add New Worker')

@section('content')
<div class="half-content"> 
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}" class="active">Worker Management</a></li> 
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>
    
    <div class="main-content create-worker-page">
        
        {{-- Hero Section --}}
        <div class="hero-section">
            <h1 class="hero-title">Onboard New Talent</h1>
            <p class="hero-subtitle">Expand your team by adding new waste collection workers to the system.</p>
        </div>

        {{-- Form Section --}}
        <div class="form-card-wrapper">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.workers.store') }}" method="POST" class="worker-form">
                @csrf
                
                <div class="form-section-title">Worker Profile</div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter worker's full name" required>
                        @error('name')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter worker's email" required>
                        @error('email')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g., +94771234567">
                        @error('phone')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Residential Address</label>
                        <textarea id="address" name="address" placeholder="Enter full residential address" required>{{ old('address') }}</textarea>
                        @error('address')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-section-title credentials-title">Account Credentials</div>

                <div class="credentials-group">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Minimum 8 characters" required>
                            @error('password')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary submit-btn">Add Worker Account</button>
                    <a href="{{ route('admin.workers') }}" class="btn btn-secondary cancel-btn">Cancel and Go Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* ----------------------------------
   General Layout
-----------------------------------*/


.main-content {
    flex-grow: 1;
    padding: 40px 50px;
    background-color: #f9fafc;
}

/* ----------------------------------
   Hero Section (Fresh & Professional)
-----------------------------------*/
.hero-section {
    background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
    color: #fff;
    padding: 60px 40px;
    border-radius: 16px;
    margin-bottom: 40px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    text-align: center;
    transition: all 0.3s ease;
}

.hero-section:hover {
    transform: scale(1.01);
    box-shadow: 0 16px 35px rgba(0, 0, 0, 0.2);
}

.hero-title {
    font-size: 3.2em;
    margin-bottom: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-shadow: 1px 2px 4px rgba(255, 255, 255, 0.25);
}

.hero-subtitle {
    font-size: 1.15em;
    opacity: 0.95;
    max-width: 700px;
    margin: 0 auto;
}

/* ----------------------------------
   Form Card (Soft and Elegant)
-----------------------------------*/
.form-card-wrapper {
    background: #ffffff;
    padding: 45px 50px;
    border-radius: 16px;
    border: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.3s ease;
}

.form-card-wrapper:hover {
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

/* ----------------------------------
   Form Design
-----------------------------------*/
.worker-form .form-row {
    display: flex;
    gap: 40px;
    margin-bottom: 30px;
}

.worker-form .form-group {
    flex: 1;
}

.worker-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 700;
    color: #2e3a59;
    font-size: 0.95em;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.worker-form input[type="text"],
.worker-form input[type="email"],
.worker-form input[type="password"],
.worker-form textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #cfd8dc;
    border-radius: 10px;
    font-size: 1em;
    color: #37474f;
    background: #fdfdfd;
    transition: all 0.3s ease;
}

.worker-form input:focus,
.worker-form textarea:focus {
    border-color: #00b09b;
    box-shadow: 0 0 0 4px rgba(0, 176, 155, 0.25);
    outline: none;
    background: #ffffff;
}

.worker-form textarea {
    resize: vertical;
    min-height: 110px;
}

/* ----------------------------------
   Section Titles
-----------------------------------*/
.form-section-title {
    font-size: 1.6em;
    font-weight: 700;
    color: #37474f;
    margin-top: 50px;
    margin-bottom: 25px;
    padding-bottom: 12px;
    border-bottom: 4px solid #e0f2f1;
    padding-left: 5px;
}

.credentials-title {
    margin-bottom: 12px;
    color: #00796b;
}

/* ----------------------------------
   Credential Group (Soft Highlight)
-----------------------------------*/
.credentials-group {
    background: linear-gradient(135deg, #e0f7fa 0%, #f1f8e9 100%);
    padding: 30px 35px;
    border-radius: 14px;
    border: 1px solid #cfd8dc;
    margin-bottom: 25px;
}

/* ----------------------------------
   Buttons
-----------------------------------*/
.form-actions {
    margin-top: 50px;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}

.btn {
    padding: 14px 35px;
    border-radius: 10px;
    font-size: 1.05em;
    font-weight: 700;
    border: none;
    letter-spacing: 0.6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.submit-btn {
    background: linear-gradient(135deg, #43a047 0%, #66bb6a 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(67, 160, 71, 0.3);
}

.submit-btn:hover {
    background: linear-gradient(135deg, #2e7d32 0%, #4caf50 100%);
    transform: translateY(-2px);
    box-shadow: 0 7px 20px rgba(46, 125, 50, 0.4);
}

.cancel-btn {
    background: linear-gradient(135deg, #9e9e9e 0%, #bdbdbd 100%);
    color: #fff;
    box-shadow: 0 3px 10px rgba(158, 158, 158, 0.25);
}

.cancel-btn:hover {
    background: linear-gradient(135deg, #757575 0%, #9e9e9e 100%);
    transform: translateY(-2px);
}

/* ----------------------------------
   Alert Messages
-----------------------------------*/
.alert {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
    font-weight: 600;
    font-size: 1em;
    text-align: center;
}

.alert-success {
    background: #e6f4ea;
    color: #1b5e20;
    border-left: 5px solid #43a047;
}

.alert-danger {
    background: #ffebee;
    color: #b71c1c;
    border-left: 5px solid #e53935;
}

/* ----------------------------------
   Error Message
-----------------------------------*/
.error-message {
    color: #e53935;
    font-weight: 600;
    font-size: 0.85em;
    margin-top: 5px;
    display: block;
}

/* ----------------------------------
   Sidebar Adjustments
-----------------------------------*/
.sidebar {
    padding-right: 0;
}
</style>

@endsection

