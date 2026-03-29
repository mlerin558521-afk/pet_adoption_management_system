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

    <main style="flex:1; padding:20px;">
        <h2>Pet List</h2>
        <table border="1">
            <tr>
                <th>ID</th><th>Name</th><th>Type</th><th>Age</th><th>Status</th><th>Action</th>
            </tr>
            @foreach($pets as $pet)
            <tr>
                <td>{{ $pet->id }}</td>
                <td>{{ $pet->name }}</td>
                <td>{{ $pet->type }}</td>
                <td>{{ $pet->age }}</td>
                <td>{{ $pet->status }}</td>
                <td>
                    <a href="{{ route('pets.show',$pet->id) }}"><button type="button" class="btn">View</button></a>
                    <a href="{{ route('pets.edit',$pet->id) }}"><button type="button" class="btn">Edit</button></a>
                    <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" style="display:inline;" id="deleteForm{{ $pet->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete {{ $pet->name }}?');">Delete</button>
                    </form>

                </td>
            </tr>
            @endforeach
        </table>
    </main>
</div>
@endsection
