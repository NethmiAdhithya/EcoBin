@extends('layouts.app')

@section('title', 'Admin - System Settings')

@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}">Worker Management</a></li>
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}" class="active">System Settings</a></li>
        </ul>
    </aside>

    <div class="main-content system-settings-content">
        <h1>System Settings</h1>
        <p class="subtitle">Manage global application behavior, user interface preferences, and application details.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="card settings-form-container">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                @method('PUT') {{-- Use PUT method for updates --}}

                <div class="settings-section">
                    <h3>User Interface Preferences</h3>
                    <p class="section-description">Customize the look and feel of the administration panel.</p>

                    <div class="form-group setting-row">
                        <label for="theme_mode">Application Theme:</label>
                        <div class="input-control">
                            <select id="theme_mode" name="theme_mode" class="form-control">
                                {{-- Assuming $settings['theme_mode'] holds the current value --}}
                                <option value="light" {{ ($settings['theme_mode'] ?? 'light') == 'light' ? 'selected' : '' }}>Light Mode</option>
                                <option value="dark" {{ ($settings['theme_mode'] ?? 'light') == 'dark' ? 'selected' : '' }}>Dark Mode</option>
                                <option value="system" {{ ($settings['theme_mode'] ?? 'light') == 'system' ? 'selected' : '' }}>System Default</option>
                            </select>
                            <small>Change the default color scheme for the admin dashboard.</small>
                        </div>
                    </div>

                    <div class="form-group setting-row">
                        <label for="default_language">Default Language:</label>
                        <div class="input-control">
                            <select id="default_language" name="default_language" class="form-control">
                                {{-- Assuming $settings['default_language'] holds the current value --}}
                                <option value="en" {{ ($settings['default_language'] ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                <option value="si" {{ ($settings['default_language'] ?? 'en') == 'si' ? 'selected' : '' }}>Sinhala (සිංහල)</option>
                                <option value="ta" {{ ($settings['default_language'] ?? 'en') == 'ta' ? 'selected' : '' }}>Tamil (தமிழ்)</option>
                            </select>
                            <small>Set the primary language for system messages and UI elements.</small>
                        </div>
                    </div>
                </div>

                <hr class="separator">

                <div class="settings-section">
                    <h3>Notifications & Alerts</h3>
                    <p class="section-description">Control real-time notifications for critical system events.</p>

                    <div class="form-group setting-row switch-row">
                        <label for="email_alerts">Email Alerts for Complaints:</label>
                        <div class="input-control switch-container">
                            <input type="checkbox" id="email_alerts" name="email_alerts" value="1" {{ ($settings['email_alerts'] ?? true) ? 'checked' : '' }}>
                            <small>Receive an email immediately when a new customer complaint is submitted.</small>
                        </div>
                    </div>
                </div>

                <hr class="separator">

                <div class="settings-section">
                    <h3>Application Details</h3>
                    <div class="form-group setting-row">
                        <label for="app_version">Current Application Version:</label>
                        <div class="input-control">
                             <input type="text" id="app_version" value="{{ $settings['app_version'] ?? '1.0.0' }}" readonly class="form-control read-only-input">
                            <small>Read-only: Used for internal system tracking and updates.</small>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn primary-btn">Save System Settings</button>
            </form>
        </div>
    </div>
</div>

<style>
    /* General Form and Layout Styles */
    .system-settings-content {
        max-width: 900px;
        margin: 0 auto;
    }
    .settings-form-container {
        padding: 30px;
    }
    .settings-section h3 {
        margin-top: 0;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 15px;
        color: #007bff; /* Use primary color for section titles */
    }
    .section-description {
        margin-bottom: 20px;
        color: #6c757d;
        font-size: 0.95em;
    }

    /* Setting Row Layout */
    .setting-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px dashed #f1f1f1;
    }
    .setting-row label {
        flex: 1;
        font-weight: 600;
        margin-right: 20px;
        color: #333;
    }
    .setting-row .input-control {
        flex: 1.5;
        max-width: 350px;
        text-align: right;
    }

    /* Form Inputs */
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .read-only-input {
        background-color: #f8f9fa;
        color: #555;
    }
    .form-group small {
        display: block;
        color: #6c757d;
        margin-top: 5px;
        font-size: 0.85em;
        text-align: left; /* Align small text left within its container */
    }
    .setting-row .input-control small {
        text-align: right;
    }

    /* Separator */
    .separator {
        border: 0;
        height: 1px;
        background: #eee;
        margin: 30px 0;
    }
    
    /* Submit Button */
    .primary-btn {
        background-color: #007bff;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
        transition: background-color 0.2s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        margin-top: 20px;
    }
    .primary-btn:hover {
        background-color: #0056b3;
    }
    
    /* Simple Checkbox/Switch styling (for email_alerts) */
    .switch-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }
    .switch-row .switch-container input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin-bottom: 8px; /* Space between checkbox and small text */
    }
</style>
@endsection