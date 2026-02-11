@extends('user.layouts.master')

@section('title', 'Edit Post')

@section('content')

<h3 class="fw-bold mb-4">Edit Post</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ route('user-posts.update', $post) }}">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $post->title) }}">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Body -->
            <div class="mb-3">
                <label class="form-label">Post Content</label>
                <textarea name="body"
                          rows="6"
                          class="form-control">{{ old('body', $post->body) }}</textarea>

                @error('body')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-edit"></i> Update Post
                </button>

                <a href="{{ route('user.dashboard') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
