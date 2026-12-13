@extends('layouts.layout')

@section('content')

    <h2 class="mb-2">Got Something to Spill?</h2>

    <p class="text-muted mb-4">
        Every secret has a story. Go on, we're listening.
    </p>

    <form action="/blogs" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Author</label>

            <select name="user_id" class="form-select">
                <option value="">Select an author</option>

                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach

            </select>

            @error('user_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>

            <input type="text" name="title" class="form-control"
                placeholder="Give us a headline worth talking about..."
                value="{{ old('title') }}">

            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>

            <input type="text" name="description" class="form-control"
                placeholder="A little preview of what's to come..."
                value="{{ old('description') }}">

            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Body</label>

            <textarea name="body" class="form-control" rows="6"
                placeholder="Don't leave out the details. Spill it all...">{{ old('body') }}</textarea>

            @error('body')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-pink">
            Publish the Story
        </button>

    </form>

@endsection
