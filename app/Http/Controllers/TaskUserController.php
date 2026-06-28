<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskUser;

class TaskUserController extends Controller
{
    public function index()
    {
        $users = TaskUser::with('tasks')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }
    
    public function show(TaskUser $user)
    {
        $user->load('tasks');

        return view('users.show', compact('user'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function edit(TaskUser $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, TaskUser $user)
    {
        // Validate
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:task_users,email,' . $user->id,
        ]);

        // Update
        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function delete(TaskUser $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }

    /*public function edit(TaskUser $user)
    {
        return view('users.edit', compact('user'));
    }

    public function delete(TaskUser $user)
    {
        $user->delete(); 

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    } */

    public function store(Request $request)
    {
        // Validate and store the new user
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
        ]);

        TaskUser::create($validatedData);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }
}
