<!DOCTYPE html>
<html>
<head>
    <title>Pet Adoption Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        header {
            background: #1976d2;
            color: white;
            padding: 15px 20px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        🐾 Pet Adoption Management System
    </header>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
