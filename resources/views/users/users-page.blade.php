@extends('layouts.layout')

@section('content')

    <h2 class="mb-2">Spotted: The Inner Circle</h2>
    <p class="text-muted mb-4">
        New faces, familiar names, and stories waiting to unfold. 
        Let's see who's on the list.
    </p>

    <!-- Add User Form -->
    <form action="/users" method="POST" class="mb-5">

        @csrf

        <h3 class="mb-3">A New Name on the List?</h3>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                placeholder="What's your name, darling?"
                value="{{ old('name') }}">

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                placeholder="Your little inbox secret..."
                value="{{ old('email') }}">

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-pink">
            Add to the Circle
        </button>

    </form>

    <!-- Users Table -->
    <h3 class="mb-2">The Guest List</h3>
    <p class="text-muted mb-3">
        Every name has a story. And darling, we love a good story.
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Blogs</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            {{ $user->blogs_count }}
                            {{ $user->blogs_count == 1 ? 'story' : 'stories' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Well, well. Looks like nobody's made the list yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

@endsection
