@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
            <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}" class="active">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>

    <div class="main-content policy-page-content">
        <h1 class="page-header-title">Official Terms & Conditions</h1>
        <p class="subtitle page-header-subtitle">Review the organizational policies governing waste handling, the customer rewards program, and compliance guidelines.</p>

        <div class="card policy-view charming-card">
            
            <h2 class="section-title-charming policy-section-header">Customer Reward Program Summary</h2>
            
            <div class="policy-summary-box reward-highlight">
                <div class="summary-point">
                    <span class="point-number">1</span>
                    <p><strong>Waste Sales Eligibility:</strong> Customers can sell eligible items directly from their homes to the organization based on accepted item categories.</p>
                </div>
                <div class="summary-point">
                    <span class="point-number">2</span>
                    <p><strong>Coin Accrual Rate:</strong> When selling, customers earn {{ $coinRate ?? 'N/A' }} coins for every kilogram (KG) of eligible waste collected by our team.</p>
                </div>
                <div class="summary-point">
                    <span class="point-number">3</span>
                    <p><strong>Redemption Threshold:</strong> Once a customer collects a total of {{ $keellsThreshold ?? 'N/A' }} coins, they become eligible to receive a free Keells goods pack from the organization as a reward.</p>
                </div>
            </div>
            
            <hr class="separator-bold">

            <h2 class="section-title-charming policy-section-header full-policy-header">Full Policy and Guidelines</h2>
            <div class="policy-content-display">
                {!! nl2br(e($policyContent)) !!} 
            </div>
        </div>
    </div>
</div>
<style>
    :root {
        --primary-color-blue: #007bff; /* Deep Blue for professionalism */
        --secondary-color-teal: #17a2b8; /* Teal for contrast/charm */
        --highlight-green: #28a745; /* Success/Reward color */
        --text-color: #343a40; /* Dark text for readability */
        --subtitle-color: #6c757d;
        --border-color: #dee2e6;
        --card-bg: #fff;
    }

    .policy-page-content {
        max-width: 900px;
    }
    
    .page-header-title {
        color: var(--primary-color-blue);
        font-weight: 800;
    }
    .page-header-subtitle {
        color: var(--subtitle-color);
        margin-bottom: 30px;
        font-size: 1.05em;
    }

    /* Card Styling */
    .charming-card {
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08); /* More refined shadow */
        background-color: var(--card-bg);
    }
    
    /* Section Titles */
    .policy-section-header {
        font-weight: 700;
        color: var(--secondary-color-teal);
        border-bottom: 2px solid rgba(23, 162, 184, 0.2); /* Subtle underline */
        padding-bottom: 10px;
        margin-top: 0;
        font-size: 1.5em;
    }
    .full-policy-header {
        color: var(--text-color);
    }
    
    /* Reward Highlight Box (More Structured) */
    .policy-summary-box {
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 30px;
        line-height: 1.8;
    }

    /* Charming Color for the Summary Box */
    .reward-highlight {
        background-color: #f8fafd; /* Very Light Blue background */
        border: 1px solid var(--secondary-color-teal);
        color: var(--text-color);
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }
    .summary-point {
        display: flex;
        align-items: flex-start;
        font-size: 1.05em;
    }
    .summary-point p {
        margin: 0;
        padding-left: 10px;
    }
    .point-number {
        background-color: var(--secondary-color-teal);
        color: white;
        min-width: 25px;
        height: 25px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9em;
        box-shadow: 0 2px 5px rgba(23, 162, 184, 0.4);
    }
    .reward-highlight strong {
        color: var(--highlight-green);
        font-weight: 800;
    }

    /* Separator */
    .separator-bold {
        border: 0;
        height: 2px;
        background: linear-gradient(to right, #fff, var(--border-color) 50%, #fff);
        margin: 40px 0;
    }

    /* Policy Content Display */
    .policy-content-display {
        white-space: pre-wrap; 
        line-height: 1.8;
        font-size: 1em;
        color: var(--text-color);
        padding: 0 10px; 
    }
</style>
@endsection