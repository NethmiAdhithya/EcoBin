@extends('layouts.app')

@section('title', 'My Coins')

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
                <li><a href="{{ route('customer.myCoins') }}" class="active">My Coins</a></li>
                <li><a href="{{ route('customer.feedback') }}">Send Feedback</a></li>
                <li><a href="{{ route('customer.reports') }}">Reports</a></li>
                <li><a href="{{ route('customer.profile') }}">My Profile</a></li>
            </ul>
        </aside>

    <div class="main-content">
        <h1>My Coins</h1>
        <p class="subtitle">Track your earned coins and progress towards the Keells rewards pack.</p>

        <div class="card coins-summary">
            <div class="coin-total-box">
                <h2>Current Coin Balance</h2>
                <div class="coin-value">{{ number_format($currentCoins ?? 0) }} 💰</div>
            </div>
            
            <div class="reward-progress-box">
                <h2>Keells Pack Reward Goal</h2>
                @php
                    $progress = ($currentCoins / $keellsThreshold) * 100;
                    $remaining = $keellsThreshold - $currentCoins;
                    $progress = min(100, $progress); // Cap at 100%
                @endphp

                <p>Threshold to Redeem: <strong>{{ number_format($keellsThreshold) }} Coins</strong></p>
                
                <div class="progress-bar-container">
                    <div class="progress-bar" style="width: {{ $progress }}%;"></div>
                </div>

                @if ($remaining > 0)
                    <p class="progress-note">You need **{{ number_format($remaining) }}** more coins to redeem your free Keells goods pack!</p>
                @else
                    {{-- 👇 MODIFICATION STARTS HERE 👇 --}}
                    <p class="progress-note completed-note">
                        🎉 **Congratulations! You are eligible for the Keells goods pack!**
                    </p>
                    
                    <a href="{{ route('customer.keellsReward') }}" class="btn btn-redeem-link">
                        Go to Redemption Page
                    </a>
                    {{-- 👆 MODIFICATION ENDS HERE 👆 --}}
                @endif
            </div>
        </div>
        
        <hr>

        <div class="card history-section">
            <h2>Coin History</h2>
            <p>Coin transaction history would be displayed here (e.g., earnings from each collection, redemption records).</p>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @if($transactions->count())
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <span class="type-{{ $transaction->type }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->description }}</td>
                                <td style="font-weight: 600; color: {{ $transaction->type == 'credit' ? 'green' : 'red' }}">
                                    {{ $transaction->type == 'credit' ? '+' : '-' }}{{ number_format($transaction->amount) }}
                                </td>
                                <td>{{ number_format($transaction->new_balance) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="5" class="empty-state">No recent coin transactions available.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
    .completed-note {
        color: green;
        font-weight: 700;
        margin-bottom: 10px; /* Add space above the button */
    }
    
    /* 👇 ADD THIS STYLE FOR THE REDEEM BUTTON LINK 👇 */
    .btn-redeem-link {
        display: inline-block;
        background-color: #FFD700; /* Gold color */
        color: #333; /* Dark text */
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none; /* Remove underline */
        font-weight: 600;
        transition: background-color 0.2s;
    }
    .btn-redeem-link:hover {
        background-color: #ffc400; /* Slightly darker gold on hover */
    }
    /* ... (existing styles) ... */
    .type-credit {
        color: green;
        font-weight: 500;
    }
    .type-debit {
        color: red;
        font-weight: 500;
    }
    .coins-summary {
        display: flex;
        gap: 30px;
        padding: 30px;
        margin-bottom: 30px;
    }
    .coin-total-box, .reward-progress-box {
        flex: 1;
        padding: 20px;
        border-radius: 8px;
    }
    .coin-total-box {
        background-color: #fffbe6;
        border: 1px solid #ffe0b2;
    }
    .reward-progress-box {
        background-color: #e3f2fd;
        border: 1px solid #bbdefb;
    }
    .coin-value {
        font-size: 3em;
        font-weight: 700;
        color: #FFD700; /* Gold */
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    .progress-bar-container {
        height: 10px;
        background-color: #ddd;
        border-radius: 5px;
        overflow: hidden;
        margin: 15px 0;
    }
    .progress-bar {
        height: 100%;
        background-color: #4BC0C0; /* Teal */
        transition: width 0.5s ease;
    }
    .progress-note {
        font-size: 1.1em;
        font-weight: 500;
        color: #333;
    }
    .completed-note {
        color: green;
        font-weight: 700;
    }
    .history-section {
        padding: 30px;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    .data-table th, .data-table td {
        border: 1px solid #eee;
        padding: 10px;
        text-align: left;
    }
    .data-table th {
        background-color: #f8f8f8;
    }
    .empty-state {
        text-align: center;
        font-style: italic;
        color: #999;
    }
</style>
@endsection