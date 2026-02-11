<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;



class UserPostController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $posts = Post::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(5);

        return view('user.dashboard', [
            'posts' => $posts,
            'totalPosts' => $posts->total()
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('user.posts.create', compact('categories'));
    }

    /**
     * Store new post
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
        ]);

        Post::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'body' => $request->body,
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Post created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        $categories = Category::orderBy('name')->get();

        return view('user.posts.edit', compact('post', 'categories'));
    }

    /**
     * Update post
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'category_id' => $request->category_id,
            'body' => $request->body,
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Post updated successfully.');
    }

    /**
     * Delete post
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Post deleted successfully.');
    }
}
