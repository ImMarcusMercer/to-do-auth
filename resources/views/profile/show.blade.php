@extends('layout.app')

@section('title', 'Profile')

@section('content')
<h2>My Profile</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/profile">
    @csrf
    <input type="text" name="name" value="{{ $user->name }}" required>
    <input type="email" name="email" value="{{ $user->email }}" required>
    <input type="password" name="password" placeholder="New Password (optional)">
    <button>Update Profile</button>
</form>
@endsection
