<x-layout>
    <x-slot name="title">
        Edit Task
    </x-slot>

    <x-slot name="content">
        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
        @method('PUT')
        <h1 class="page-header text-center">Edit Task</h1>
            @csrf

            <!-- Task name -->
            <div class="form-group">
                <label for="title">Task Name</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $task->title) }}" required> 
            </div>

            <!-- Task description -->
            <div class="form-group">
                <label for="description">Task Description</label>
                <textarea class="form-control" id="description" name="description" required>{{ old('description', $task->description) }}</textarea>
            </div>

            <!-- Task status -->
            <div class="form-group">
                <label for="status">Task Status</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }}>Todo</option>
                    <option value="doing" {{ old('status', $task->status) == 'doing' ? 'selected' : '' }}>Doing</option>
                    <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            <!-- Task deadline -->
            <div class="form-group">
                <label for="deadline_at">Task Deadline</label>
                <input type="datetime-local" class="form-control" id="deadline_at" name="deadline_at" value="{{ old('deadline_at', $task->deadline_at) }}" required>
            </div>

            <!-- Task user -->
            <div class="form-group">
                <label for="user_id">Assign to User</label>
                <select class="form-control" id="user_id" name="user_id" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $task->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-danger">Discard Changes</a>
            <button type="submit" class="btn btn-primary">Update Task</button>

            <!-- Display validation errors -->
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>

    </x-slot>
</x-layout>