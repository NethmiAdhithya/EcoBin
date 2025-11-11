@extends('layouts.app')

@section('title', 'Keells Reward Redemption')

@section('content')
<div class="half-content">
    <aside class="sidebar customer-sidebar">
        {{-- Include your customer sidebar here --}}
        <ul>
            <li><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('customer.routes') }}">Collection Routes</a></li>
            <li><a href="{{ route('customer.request') }}">Request Collection</a></li>
            <li><a href="{{ route('customer.requests') }}">My Requests</a></li>
            <li><a href="{{ route('customer.complains') }}">Submit a Complaint</a></li>
            <li><a href="{{ route('customer.policies') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('customer.myCoins') }}">My Coins</a></li>
            <li><a href="{{ route('customer.keellsReward') }}" class="active">Keells Reward</a></li>
            <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
            <li><a href="{{ route('customer.reports') }}">Reports</a></li>
            <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <header class="reward-header">
            <h1>Keells Goods Pack Reward 🎁</h1>
            <p class="subtitle">A thank you for your commitment! Redeem this exclusive pack using **{{ number_format($keellsThreshold) }}** coins.</p>
        </header>
        
        @if (session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger"><i class="fas fa-times-circle"></i> {{ session('error') }}</div>
        @endif

        <div class="card reward-box">
            <div class="reward-visual">
                {{-- 👇 FIXED: Image source updated to a functional URL for visibility 👇 --}}
                <img src="data:image/webp;base64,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" alt="Keells Goods Pack" class="reward-image">
                <div class="reward-value-tag">Rs. 5,000+ Value!</div>
            </div>
            
            <div class="reward-details">
                <h2>Your Free Keells Goods Pack</h2>
                <div class="coin-cost">
                    <i class="fas fa-coins"></i> Redemption Cost: **{{ number_format($keellsThreshold) }} Coins**
                </div>
                
                <hr class="divider">

                @if ($alreadyRedeemed)
                    <div class="alert alert-warning">
                        <p><i class="fas fa-exclamation-triangle"></i> **Already Redeemed!**</p>
                        <p>This reward has been processed. Check your registered email/phone for the unique redemption code and collection instructions.</p>
                    </div>
                @elseif ($isEligible)
                    <div class="alert alert-success status-box">
                        <p>✅ **Ready to Redeem!**</p>
                        <p>Your Current Balance: **{{ number_format($currentCoins) }} Coins**</p>
                    </div>
                    
                    <form action="{{ route('customer.processRedemption') }}" method="POST" onsubmit="return confirm('Are you sure you want to spend {{ number_format($keellsThreshold) }} coins to redeem the Keells pack?');">
                        @csrf
                        <p class="confirm-text">Confirming deduction will generate a unique reward code sent to your registered contact details.</p>
                        <button type="submit" class="btn btn-primary btn-redeem">
                            <i class="fas fa-gift"></i> Redeem Keells Pack Now
                        </button>
                    </form>
                @else
                    <div class="alert alert-danger status-box">
                        <p>❌ **Keep Earning!**</p>
                        <p>Your Current Balance: **{{ number_format($currentCoins) }} Coins**</p>
                        <p>You need **{{ number_format($keellsThreshold - $currentCoins) }}** more coins to unlock this reward.</p>
                    </div>
                    <a href="{{ route('customer.myCoins') }}" class="btn btn-back">View Coin Progress</a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Professional and Charming Styling */
    .reward-header {
        text-align: center;
        margin-bottom: 30px;
        background-color: #f0f8ff; /* Light blue/teal background */
        padding: 20px;
        border-radius: 8px;
        border-bottom: 3px solid #4BC0C0;
    }
    .reward-box {
        display: flex;
        gap: 40px;
        padding: 40px;
        text-align: left;
        border: 1px solid #ddd;
        border-radius: 12px;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.08);
        background-color: white;
    }
    .reward-visual {
        flex: 0 0 250px; /* Fixed width for image */
        text-align: center;
        position: relative;
    }
    .reward-image {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .reward-image:hover {
        transform: scale(1.03);
    }
    .reward-value-tag {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: #FF6347; /* Tomato Red for attention */
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }
    .reward-details {
        flex-grow: 1;
    }
    .coin-cost {
        font-size: 1.4em;
        font-weight: 600;
        color: #FFD700; /* Gold */
        margin-top: 10px;
    }
    .coin-cost i {
        color: #f3c200;
        margin-right: 8px;
    }
    .divider {
        border: 0;
        height: 1px;
        background-color: #eee;
        margin: 20px 0;
    }
    .btn-redeem {
        background-color: #4BC0C0;
        border: none;
        color: white;
        padding: 12px 30px;
        font-size: 1.1em;
        margin-top: 20px;
        border-radius: 8px;
        transition: background-color 0.3s;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .btn-redeem:hover {
        background-color: #3aa3a3;
    }
    .btn-back {
        background-color: #f0f0f0;
        color: #333;
        border: 1px solid #ccc;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 6px;
        font-weight: 500;
    }
    .alert i {
        margin-right: 8px;
    }
    .status-box {
        text-align: center;
        font-size: 1.2em;
        border: 2px dashed;
    }
    .confirm-text {
        font-style: italic;
        color: #777;
        margin-top: 15px;
    }
</style>
@endsection