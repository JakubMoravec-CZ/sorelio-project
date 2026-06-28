<x-layout>
    <x-slot name="title">
        Tasks
    </x-slot>

    <x-slot name="content">
        <h1 class="page-header text-center">Tasks List</h1>
        <div class="border-bottom" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="">
                <p>Table with list of tasks</p>
            </div>
            <div class="">
                <a href="{{ route('tasks.create') }}" class="btn btn-danger">+</a>
            </div>
        </div>

        <hr/>

        <table class="table">
            <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Deadline</th>
                <th>User</th>
                <th class="text-center">Action</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <th>{{ $task->title }}</th>
                        <th>{{ $task->description }}</th>
                        <th>{{ $task->status }}</th>
                        <th>{{ $task->deadline_at }}</th>
                        <th><a href="{{ route('users.show', $task->user_id) }}" class="">{{ $task->user->name }}</a></th>
                        <th>
                            <div class="text-center">
                                <a href="{{ route('tasks.show',  $task) }}">
                                    <span class="glyphicon glyphicon-search" style="color: blue;"></span>
                                </a>
                                <a href="{{ route('tasks.edit', $task->id) }}">
                                    <span class="glyphicon glyphicon-pencil" style="color: green;"></span>
                                </a>
                                <form action="{{ route('tasks.delete', $task) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </th>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-center">
            <a href="{{ route('welcome') }}" class="btn btn-primary">Return home</a>
        </div>
    </x-slot>
</x-layout>