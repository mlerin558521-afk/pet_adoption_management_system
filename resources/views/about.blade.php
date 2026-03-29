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
        <h2>About</h2>
        <p>This Pet Adoption Management System helps manage pets available for adoption.</p>
    </main>
</div>
@endsection
