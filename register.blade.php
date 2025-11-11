@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="login-container">
        <h2>Customer Registration</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="name" required placeholder="Enter your full name">

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">

            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" required placeholder="Enter your contact number">

            <label for="address">Address / Location</label>
            <input type="text" id="address" name="address" required placeholder="Enter your address">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Create a password">

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Re-enter your password">

            <button type="submit" class="login-btn">Register</button>
        </form>
    </div>
@endsection
