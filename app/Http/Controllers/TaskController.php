<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Session;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Session::get('user_id'))->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create([
            'user_id' => Session::get('user_id'),
            'title' => $request->title,
        ]);

        return back();
    }

    public function edit(Task $task)
    {
        if ($task->user_id !== Session::get('user_id')) {
            abort(403);
        }

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Session::get('user_id')) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task->update([
            'title' => $request->title,
        ]);

        return redirect('/tasks');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== Session::get('user_id')) {
            abort(403);
        }

        $task->delete();
        return back();
    }
}
