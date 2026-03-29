@extends('layout')

@section('content')
<div style="display:flex; min-height:80vh;">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <aside>
        <h3>Dashboard</h3>
        <ul>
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
            <h2>Edit Pet</h2>
            <form action="{{ route('pets.update',$pet->id) }}" method="POST">
                @csrf @method('PUT')

                <label>Name:</label>
                <input type="text" name="name" value="{{ $pet->name }}">

                <label>Type:</label>
                <input type="text" name="type" value="{{ $pet->type }}">

                <label>Age:</label>
                <input type="number" name="age" value="{{ $pet->age }}">

                <button type="submit" class="btn">Update</button>
            </form>
        </div>
    </main>
</div>
@endsection
