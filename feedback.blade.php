@extends('layouts.app')

@section('title', 'Send Feedback')

@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
            <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.feedback') }}" class="active">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>

    <div class="main-content feedback-content">
        <h1 class="page-header-title">Share Your Experience</h1>
        <p class="subtitle page-header-subtitle">Your opinion drives our commitment to excellence. Please provide a rating and constructive comments.</p>

        @if(session('success'))
            <div class="alert alert-success feedback-success-box">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger feedback-error-box">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger feedback-error-box">Please select a rating and ensure your comments are within the allowed limit.</div>
        @endif

        <div class="card form-container feedback-form-card">
            <form action="{{ route('customer.feedback.store') }}" method="POST">
                @csrf
                
                <div class="form-group required-field rating-group">
                    <label class="rating-label">Service Rating (1 to 5 Stars):</label>
                    <div class="rating-input">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                            <label for="star{{ $i }}" title="{{ $i }} Stars"><span>{{ $i }}</span></label>
                        @endfor
                    </div>
                    @error('rating')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <div class="form-group required-field">
                    <label for="content">Comments / Suggestions:</label>
                    <textarea id="content" name="content" rows="8" class="form-control textarea-focus" required>{{ old('content') }}</textarea>
                    <small class="hint-text">Tell us what you loved, or how we can improve our collection, support, or system. (Max 1000 characters)</small>
                    @error('content')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="submit-btn feedback-submit-btn">Submit Valuable Feedback</button>
            </form>
        </div>
    </div>
</div>
<style>
    :root {
        --primary-color: #3f51b5; /* Indigo/Blue for professionalism */
        --accent-color: #ff9800; /* Amber/Orange for star rating and charm */
        --light-bg: #e8eaf6; /* Very light lavender/blue tint */
        --text-color: #343a40;
        --error-color: #dc3545;
    }
    
    .feedback-content {
        max-width: 700px;
    }
    .page-header-title {
        color: var(--primary-color);
        font-weight: 800;
    }
    .page-header-subtitle {
        color: var(--text-color);
        margin-bottom: 30px;
    }

    /* Form Card */
    .feedback-form-card {
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    /* Rating Input Styling */
    .rating-group {
        text-align: center;
        margin-bottom: 40px;
        padding: 15px;
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        background-color: var(--light-bg);
    }
    .rating-label {
        font-size: 1.1em;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    /* Star container */
    .rating-input {
        display: flex;
        flex-direction: row-reverse; /* Allows easy CSS check for sibling selectors */
        justify-content: center;
        margin-top: 10px;
    }
    .rating-input input[type="radio"] {
        display: none;
    }
    
    /* Star appearance (using SVG Data URI for no external icon dependency) */
    .rating-input label {
        cursor: pointer;
        width: 35px;
        height: 35px;
        margin: 0 4px;
        transition: color 0.2s, transform 0.2s;
        
        /* Base (unfilled) star: gray */
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="%23ccc" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>');
        background-size: cover;
        
        /* Hide numbers inside label */
        text-indent: -9999px; 
        overflow: hidden;
    }

    /* Filled state (checked and hover) */
    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        /* Filled star: Accent Color */
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="%23FF9800" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>');
        transform: scale(1.05); /* Subtle effect on hover/check */
    }

    /* Form Controls and General Styles (reusing your base styles) */
    .form-group label {
        font-weight: 600;
        color: var(--text-color);
    }
    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #ddd;
    }
    .textarea-focus:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(63, 81, 181, 0.2);
        outline: none;
    }
    .hint-text {
        color: var(--subtitle-color);
        font-size: 0.85em;
    }
    .error-message {
        color: var(--error-color);
        font-weight: 500;
        margin-top: 5px;
        display: block;
    }

    /* Submit Button (Charming/Professional) */
    .feedback-submit-btn {
        background-color: var(--primary-color);
        color: white;
        padding: 14px 30px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 17px;
        width: 100%;
        transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
        text-transform: uppercase;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }
    .feedback-submit-btn:hover {
        background-color: #303f9f;
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }
    
    /* Alert Boxes */
    .feedback-success-box {
        background-color: #e8f5e9;
        color: var(--highlight-green);
        border: 1px solid #c8e6c9;
        font-weight: 600;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .feedback-error-box {
        background-color: #fce4e4;
        color: var(--error-color);
        border: 1px solid #f4c3c3;
        font-weight: 600;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>
@endsection