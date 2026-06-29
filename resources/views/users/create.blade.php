<x-layout>
    <x-slot name="title">
        Create New User
    </x-slot>

    <x-slot name="content">
        <form method="POST" action="{{ route('users.store') }}">
        <h1 class="page-header text-center">Create New User</h1>
            @csrf

            <!-- User name -->
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required> 
            </div>

            <!-- User email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required> 
            </div>

            <a href="{{ route('users.index') }}" class="btn btn-danger">Discard Changes</a>
            <button type="submit" class="btn btn-primary">Create User</button>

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