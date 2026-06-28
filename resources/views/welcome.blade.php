<x-layout>
    <x-slot name="title">
        Welcome
    </x-slot>

    <x-slot name="content">
        <h1 class="page-header text-center">Task Manager</h1>

        <p class="text-center">Welcome to the Task Management App</p>

        <div class="text-center">
            <a href="{{ route('users.index') }}" class="btn btn-primary">Show Users</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-primary">Show Tasks</a>
        </div>
    </x-slot>
</x-layout>