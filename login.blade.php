@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-container">
        <h2>Login to EcoBin</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="username">Username or Email</label>
            <input type="text" id="username" name="email" required placeholder="Enter your username or email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Enter your password">

            <label for="role">Select Role</label>
            <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="customer">Customer</option>
                <option value="worker">Worker</option>
            </select>

            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
@endsection
