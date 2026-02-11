<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class UserDashboardController extends Controller
{
    /**
     * Display only posts created by logged-in user
     */
    public function index()
    {
        $posts = Post::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(5);

        return view('user.dashboard', [
            'posts' => $posts,
            'totalPosts' => $posts->total(),
        ]);
    }
}
