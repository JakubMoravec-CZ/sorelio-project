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
                    <strong>Title:</strong> {{ $task->title }}<br>
                    <strong>Description:</strong> {{ $task->description }}<br>
                    <strong>Status:</strong> {{ $task->status }}<br>
                    <strong>Deadline:</strong> {{ $task->deadline_at }}<br>
                </li>
                <hr>
            @endforeach
        </ul>

        <div class="text-center">
            <a href="{{ route('users.index') }}" class="btn btn-primary">Show Users</a>
            <form action="{{ route('users.delete', $user) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete User</button>
            </form>
        </div>
    </x-slot>
</x-layout>