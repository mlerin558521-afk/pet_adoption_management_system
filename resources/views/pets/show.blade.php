@extends('layout')

@section('content')
<h2>Pet Details</h2>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<p><strong>Name:</strong> {{ $pet->name }}</p>
<p><strong>Type:</strong> {{ $pet->type }}</p>
<p><strong>Age:</strong> {{ $pet->age }}</p>
<p><strong>Status:</strong> {{ $pet->status }}</p>

@if($pet->status === 'Available')
    <form action="{{ route('pets.apply', $pet->id) }}" method="POST">
        @csrf
        <button type="submit">Apply to Adopt</button>
    </form>
@endif

<a href="{{ route('pets.index') }}">⬅️ Back to Pet List</a>
@endsection
