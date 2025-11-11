@extends('layouts.app')

@section('title', 'Submit a Complaint')

@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
            <li ><a href="{{ route('customer.complains') }}"class="active">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>

    <div class="main-content complain-content">
        <h1>Submit a Complaint</h1>
        <p class="subtitle">Your feedback is critical. Please provide details about issues with bins, service, or personnel.</p>

        @if(session('success'))
            <div class="alert alert-success success-box">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger error-box">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger error-box">Please correct the highlighted errors in the form before submitting.</div>
        @endif

        <div class="card form-container charmed-form">
            <form action="{{ route('customer.complains.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group required-field">
                    <label for="issue_type">Issue Type:</label>
                    <select id="issue_type" name="issue_type" class="form-control select-focus" required>
                        <option value="" disabled selected>-- Select Issue Type --</option>
                        <option value="Missed Collection" {{ old('issue_type') == 'Missed Collection' ? 'selected' : '' }}>Missed Collection (We didn't pick up)</option>
                        <option value="Damaged Bin" {{ old('issue_type') == 'Damaged Bin' ? 'selected' : '' }}>Damaged Bin (Broken or vandalized)</option>
                        <option value="Worker Misconduct" {{ old('issue_type') == 'Worker Misconduct' ? 'selected' : '' }}>Worker Misconduct (Unprofessional behavior)</option>
                        <option value="Overflowing Bin" {{ old('issue_type') == 'Overflowing Bin' ? 'selected' : '' }}>Overflowing Bin (Public bins full)</option>
                        <option value="Other" {{ old('issue_type') == 'Other' ? 'selected' : '' }}>Other (Specify in details below)</option>
                    </select>
                    @error('issue_type')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <div class="form-group">
                    <label for="bin_id">Affected Bin ID (If applicable):</label>
                    <input type="text" id="bin_id" name="bin_id" value="{{ old('bin_id') }}" placeholder="E.g., B001 or nearest location code" class="form-control">
                    <small class="hint-text">Required for public bin issues (e.g., Overflowing, Damaged).</small>
                    @error('bin_id')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group required-field">
                    <label for="comments">Details of Complaint:</label>
                    <textarea id="comments" name="comments" rows="6" class="form-control textarea-focus" required>{{ old('comments') }}</textarea>
                    <small class="hint-text">Provide the date, time, and location details to help us investigate thoroughly.</small>
                    @error('comments')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group file-upload-group">
                    <label for="photo">Upload Photo Proof (Optional):</label>
                    <input type="file" id="photo" name="photo" accept="image/*" class="form-control file-input">
                    <small class="hint-text">A clear photo significantly speeds up resolution time.</small>
                    @error('photo')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="submit-btn charmed-btn">Submit Complaint Now</button>
            </form>
        </div>
    </div>
</div>
<style>
    :root {
        --primary-color: #4BC0C0; /* Teal/Aqua for main focus */
        --secondary-color: #007bff; /* Standard Blue */
        --success-color: #28a745;
        --error-color: #dc3545;
        --text-color: #333;
        --hint-color: #6c757d;
        --border-color: #ddd;
        --shadow-subtle: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .complain-content {
        max-width: 800px;
        margin: 0 auto;
    }

    .subtitle {
        color: var(--hint-color);
        margin-bottom: 25px;
        font-size: 1.1em;
    }

    /* Form Container */
    .charmed-form {
        background: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: var(--shadow-subtle);
        border: 1px solid #f1f1f1;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 25px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--text-color);
        font-size: 1.05em;
    }
    .required-field label::after {
        content: '*';
        color: var(--error-color);
        margin-left: 5px;
    }

    /* Form Controls */
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 15px;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s;
        background-color: #fcfcfc;
    }
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(75, 192, 192, 0.2);
        outline: none;
        background-color: #fff;
    }
    
    .select-focus:focus, .textarea-focus:focus {
        /* Specific focus styles if needed */
    }

    /* File Input Styling (Basic) */
    .file-upload-group input[type="file"] {
        padding: 10px;
        border: 1px dashed var(--border-color);
        background-color: #f9f9f9;
    }

    /* Hint Text */
    .hint-text {
        display: block;
        color: var(--hint-color);
        margin-top: 8px;
        font-size: 0.85em;
    }

    /* Error Message */
    .error-message {
        color: var(--error-color);
        font-size: 0.9em;
        margin-top: 5px;
        display: block;
        font-weight: 500;
    }

    /* Button Styling */
    .charmed-btn {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 14px 40px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
        width: 100%;
        transition: transform 0.3s, box-shadow 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        margin-top: 15px;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
    }
    .charmed-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 123, 255, 0.3);
        opacity: 0.95;
    }

    /* Alert Boxes (Colorful) */
    .success-box {
        background-color: #d4edda;
        color: var(--success-color);
        border: 1px solid #c3e6cb;
        font-weight: 600;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .error-box {
        background-color: #f8d7da;
        color: var(--error-color);
        border: 1px solid #f5c6cb;
        font-weight: 600;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>
@endsection