<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoBin | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .dashboard-container {
            flex: 1;
            display: flex;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        /* Ensure footer stays at bottom */
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="dashboard-container">
        @yield('sidebar')
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @include('layouts.footer')

</body>
</html>