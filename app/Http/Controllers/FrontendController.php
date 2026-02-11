<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    /**
     * Public Post Listing
     */
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->latest()
            ->paginate(5);

        return view('frontend.index', compact('posts'));
    }

    /**
     * Single Post Detail
     */
    public function show($slug)
    {
        $post = Post::with(['user', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.show', compact('post'));
    }
}
