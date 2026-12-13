@extends('layouts.layout')

@section('content')

    <h2 class="mb-2">You Heard It Here First</h2>
    <p class="text-muted mb-4">Spotted: The latest whispers, stories, and everything worth talking about</p>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Author</th>
                    <th>Created</th>
                </tr>
            </thead>

            <tbody>
                @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->description }}</td>
                        <td>{{ $blog->user->name }}</td>
                        <td>
                            {{ $blog->created_at ? $blog->created_at->format('M j, Y') : '' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No stories yet. How terribly quiet.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

@endsection
