@extends('layout')

@section('title', 'Register')

@section('content')
<h2>Create Account</h2>

<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

    <button>Create Account</button>
</form>

<a href="/login">Already have an account?</a>
@endsection
