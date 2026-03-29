@extends('layout')

@section('content')
<div style="display:flex; min-height:80vh;">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <aside style="width:220px; background:#f4f4f4; padding:20px;">
        <h3>Dashboard</h3>
        <ul style="list-style:none; padding:0;">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('pets.create') }}" class="{{ request()->routeIs('pets.create') ? 'active' : '' }}">Add Pet</a></li>
            <li><a href="{{ route('pets.index') }}" class="{{ request()->routeIs('pets.index') ? 'active' : '' }}">View Pets</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#007bff; cursor:pointer;">
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main>
    <div class="form-card">
        <h2>🐾 Add a New Pet</h2>

        <form action="{{ route('pets.store') }}" method="POST">
            @csrf
            <label for="name">Pet Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="type">Type:</label>
            <input type="text" id="type" name="type" required>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>

            <button type="submit" class="btn">Add Pet</button>
        </form>
    </div>
</main>


@endsection
