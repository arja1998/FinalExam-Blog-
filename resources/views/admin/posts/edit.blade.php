@extends('admin.layouts.app')

@section('title', 'Edit Post')

@section('content')

<h4 class="mb-4">Edit Post</h4>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ route('posts.update', $post) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $post->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $post->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="body"
                          rows="6"
                          class="form-control">{{ old('body', $post->body) }}</textarea>
            </div>

            <button class="btn btn-primary">
                Update Post
            </button>

            <a href="{{ route('posts.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
