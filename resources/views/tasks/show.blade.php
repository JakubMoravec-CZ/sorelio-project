<x-layout>
    <x-slot name="title">
        Task Details
    </x-slot>

    <x-slot name="content">
        <h1 class="page-header text-center">Task Detail</h1>

        <p><strong>Title:</strong> {{ $task->title }}</p>
        <p><strong>Description:</strong> {{ $task->description }}</p>
        <p><strong>Status:</strong> {{ $task->status }}</p>
        <p><strong>Deadline:</strong> {{ $task->deadline_at }}</p>
        <p><strong>User:</strong> <a href="{{ route('users.show', $task->user_id) }}" class="">{{ $task->user->name }}</a></p>

        <div class="text-center">
            <a href="{{ route('tasks.index') }}" class="btn btn-primary">Show Tasks</a>
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Edit Task</a>
            <form action="{{ route('tasks.delete', $task) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Task</button>
            </form>
        </div>
    </x-slot>
</x-layout>