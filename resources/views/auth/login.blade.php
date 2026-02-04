@extends('layout')

@section('title', 'Login')

@section('content')
<h2>Login</h2>

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button>Login</button>
</form>

<a href="/register">Create account</a>
@endsection
