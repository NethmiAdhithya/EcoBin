@extends('layouts.app')

@section('title', 'Admin - Customer Feedbacks')

@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}">Worker Management</a></li>
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}" class="active">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1>Customer Thoughts & Feedback</h1>
        <p class="subtitle">View user suggestions and reviews to improve the service.</p>

        <div class="feedback-list">
            @if($feedbacks->count() > 0)
                @foreach ($feedbacks as $feedback)
                <div class="card feedback-item">
                    <div class="feedback-header">
                        <strong>From:</strong> {{ $feedback->user->name ?? 'Anonymous' }}
                        <span class="feedback-date">{{ \Carbon\Carbon::parse($feedback->created_at)->diffForHumans() }}</span>
                    </div>
                    <p class="feedback-content">{{ $feedback->content }}</p>
                    <p class="feedback-rating">Rating: {{ $feedback->rating ?? 'N/A' }}</p>
                </div>
                @endforeach
            @else
                <div class="card"><p>No customer feedback has been submitted yet.</p></div>
            @endif
        </div>
    </div>
</div>

<style>
    .feedback-item { margin-bottom: 20px; border-left: 5px solid #4BC0C0; }
    .feedback-header { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9em; color: #555; }
    .feedback-content { font-size: 1.1em; margin-bottom: 5px; }
    .feedback-rating { font-style: italic; color: #007bff; }
</style>
@endsection