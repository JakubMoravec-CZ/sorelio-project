<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TaskUser;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('user')->get();

        return view('tasks.index', compact('tasks'));
    }
    
    public function show(Task $task)
    {
        $task->load('user');
        
        return view('tasks.show', compact('task'));
    }

    public function create()
    {
        $task = TaskUser::all();
        $users = TaskUser::all();

        return view('tasks.create', compact('task', 'users'));
    }

    public function edit(Task $task)
    {
        $users = TaskUser::all();

        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        // Validate data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'status' => 'required|in:todo,doing,done',
            'deadline_at' => 'nullable|date',
            'user_id' => 'required|exists:task_users,id',
        ]);

        // Update the task
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function delete(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    public function store(Request $request)
    {
        // Validate data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'status' => 'required|in:todo,doing,done',
            'deadline_at' => 'nullable|date',
            'user_id' => 'required|exists:task_users,id',
        ]);

        // create the task
        Task::create($validatedData);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }
}
