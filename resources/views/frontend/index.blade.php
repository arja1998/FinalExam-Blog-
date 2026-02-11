@extends('frontend.layout')

@section('title', 'Home')

@section('content')

<header class="masthead" 
    style="background-image: url('{{ asset('frontend/assets/img/home-bg.jpg') }}')">
    <div class="container px-4 px-lg-5">
        <div class="site-heading">
            <h1>My Blog</h1>
            <span class="subheading">Latest Posts</span>
        </div>
    </div>
</header>

<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5">

        @foreach($posts as $post)
            <div class="post-preview">
                <a href="{{ route('post.show', $post->slug) }}">
                    <h2 class="post-title">
                        {{ $post->title }}
                    </h2>

                    <h3 class="post-subtitle">
                        {{ \Illuminate\Support\Str::limit($post->body, 120) }}
                    </h3>
                </a>

                <p class="post-meta">
                    Posted by {{ $post->user->name }}
                    in {{ $post->category->name ?? 'N/A' }}
                    on {{ $post->created_at->format('d M Y') }}
                </p>
            </div>
            <hr class="my-4" />
        @endforeach

        <div class="mt-4">
            {{ $posts->links() }}
        </div>

    </div>
</div>

@endsection
