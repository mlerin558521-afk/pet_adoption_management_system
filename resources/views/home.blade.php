@extends('layout')

@section('content')
<div style="display:flex; min-height:80vh;">

    <aside style="width:220px; background:#f4f4f4; padding:20px;">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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

    <main style="flex:1; padding:20px;">
        <h1>Pet Adoption Dashboard</h1>
        <p>Welcome back! Use the menu on the left to manage pets, add new records, or learn more about the system.</p>

        <div style="display:flex; gap:20px; margin-top:20px;">
            <div style="flex:1; background:#e8f5e9; padding:15px; border-radius:8px;">
                <h3>Total Pets</h3>
                <p>{{ \App\Models\Pet::count() }}</p>
            </div>
            <div style="flex:1; background:#e3f2fd; padding:15px; border-radius:8px;">
                <h3>Available Pets</h3>
                <p>{{ \App\Models\Pet::where('status','Available')->count() }}</p>
            </div>
            <div style="flex:1; background:#fff3e0; padding:15px; border-radius:8px;">
                <h3>Adopted Pets</h3>
                <p>{{ \App\Models\Pet::where('status','Adopted')->count() }}</p>
            </div>
        </div>
    </main>
</div>
@endsection
