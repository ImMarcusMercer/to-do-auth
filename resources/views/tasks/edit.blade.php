@extends('layout')

@section('title', 'Edit Task')

@section('content')
<h2>Edit Task</h2>

<form method="POST" action="/tasks/{{ $task->id }}">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $task->title }}" required>
    <button>Update Task</button>
</form>
@endsection
