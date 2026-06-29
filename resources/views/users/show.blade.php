<x-layout>
    <x-slot name="title">
        User Details
    </x-slot>

    <x-slot name="content">
        <h1 class="page-header text-center">User Detail</h1>

        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>

        <h2 class="page-header text-center">Tasks Assigned to User</h2>

        <ul>
            @foreach ($user->tasks as $task)
                <li>
                    <strong>Title:</strong> <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-link">{{ $task->title }}</a><br>
                    <strong>Description:</strong> {{ $task->description }}<br>
                    <strong>Status:</strong> {{ $task->status }}<br>
                    <strong>Deadline:</strong> {{ $task->deadline_at }}<br>
                </li>
                <hr>
            @endforeach
        </ul>

        <div class="text-center">
            <a href="{{ route('users.index') }}" class="btn btn-primary">Show Users</a>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit User</a>
            @if($user->tasks->isEmpty())
                <form action="{{ route('users.delete', $user) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </form>
            @endif
        </div>
    </x-slot>
</x-layout>