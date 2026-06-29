<x-layout>
    <x-slot name="title">
        Users
    </x-slot>

    <x-slot name="content">
        <h1 class="page-header text-center">Users List</h1>
        <div class="border-bottom" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="">
                <p>Table with list of users</p>
            </div>
            <div class="">
                <a href="{{ route('users.create') }}" class="btn btn-danger">+</a>
            </div>
        </div>

        <hr/>

        <table class="table">
            <thead>
            <tr>
                <th>Name</th>
                <th>E-mail</th>
                <th class="text-center">Action</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <th>{{ $user->name }}</th>
                        <th>{{ $user->email }}</th>
                        <th>
                            <div class="text-center">
                                <a href="{{ route('users.show', $user) }}">
                                    <span class="glyphicon glyphicon-search" style="color: blue;"></span>
                                </a>
                                <a href="{{ route('users.edit', $user->id) }}">
                                    <span class="glyphicon glyphicon-pencil" style="color: green;"></span>
                                </a>
                                @if($user->tasks->isEmpty())
                                    <form action="{{ route('users.delete', $user) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete User</button>
                                    </form>
                                @else
                                    <button type="submit" class="btn btn-danger btn-sm" disabled>User has assigned tasks</button>
                                @endif
                                <!-- <form action="{ route('users.delete', $user) }}" method="POST" style="display: inline;">
                                    csrf
                                    method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form> -->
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