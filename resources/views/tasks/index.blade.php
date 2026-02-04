@extends('layout')

@section('title', 'My Tasks')

@section('content')
<h2>My To-Do List</h2>

<form method="POST" action="/tasks">
    @csrf
    <input type="text" name="title" placeholder="New task" required>
    <button>Add Task</button>
</form>

<div class="task-grid">
@foreach($tasks as $task)
    <div class="task-card">
        <div class="task-title">
            {{ $task->title }}
        </div>

        <div class="task-actions">
            <a href="/tasks/{{ $task -> id }}/edit" class="edit-btn">Edit</a>

            <form action="/tasks/{{ $task->id }}" method="POST"
            onclick="return confirm('Are you sure you want to delete this task?')">
                @csrf
                @method('DELETE')
                <button class="delete-btn">Delete</button>
            </form>
        </div>
    </div>
@endforeach
</div>

@endsection
