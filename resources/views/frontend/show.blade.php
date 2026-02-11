@extends('frontend.layout')

@section('title', $post->title)

@section('content')

<header class="masthead" 
    style="background-image: url('{{ asset('frontend/assets/img/post-bg.jpg') }}')">
    <div class="container px-4 px-lg-5">
        <div class="post-heading">
            <h1>{{ $post->title }}</h1>

            <span class="meta">
                Posted by {{ $post->user->name }}
                in {{ $post->category->name ?? 'N/A' }}
                on {{ $post->created_at->format('d M Y') }}
            </span>
        </div>
    </div>
</header>

<article class="mb-4">
    <div class="container px-4 px-lg-5">
        {!! nl2br(e($post->body)) !!}
    </div>
</article>

@endsection
