@extends('user.layouts.master')

@section('title', 'Create Post')

@section('content')

<h3 class="fw-bold mb-4">Create New Post</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('user-posts.store') }}">
            @csrf

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title') }}">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                          class="form-control">{{ old('body') }}</textarea>

                @error('body')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Save Post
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
