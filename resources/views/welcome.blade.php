<!DOCTYPE html>
<html>
<head>
    <title>Pet Adoption System - Welcome</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>🐾 Pet Adoption Management System</header>

    {{-- Default welcome box --}}
    @if(!request()->has('action'))
        <div class="welcome-box">
            <h2>Welcome!</h2>
            <p>Manage pet adoption records with ease.<br>
            Please choose an option below:</p>

            <div class="button-group">
                <a href="{{ route('welcome', ['action' => 'login']) }}" class="btn">Login</a>
                <a href="{{ route('welcome', ['action' => 'register']) }}" class="btn">Register</a>
            </div>
        </div>
    @endif

    {{-- Login form --}}
    @if(request()->get('action') === 'login')
        <div class="auth-box">
            <h2>Login</h2>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <button type="submit">Login</button>
            </form>
            <p style="text-align:center; margin-top:15px;">
                Don’t have an account? <a href="{{ route('welcome', ['action' => 'register']) }}">Register here</a>
            </p>
        </div>
    @endif

    {{-- Register form --}}
    @if(request()->get('action') === 'register')
        <div class="auth-box">
            <h2>Register</h2>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <label>Name:</label>
                <input type="text" name="name" required>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <label>Confirm Password:</label>
                <input type="password" name="password_confirmation" required>
                <button type="submit">Register</button>
            </form>
            <p style="text-align:center; margin-top:15px;">
                Already have an account? <a href="{{ route('welcome', ['action' => 'login']) }}">Login here</a>
            </p>
        </div>
    @endif
</body>
</html>
