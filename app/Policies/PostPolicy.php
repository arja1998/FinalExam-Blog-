<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Admin can update any post
     * User can update only own post
     */
    public function update(User $user, Post $post)
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $post->user_id === $user->id;
    }

    /**
     * Admin can delete any post
     * User can delete only own post
     */
    public function delete(User $user, Post $post)
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $post->user_id === $user->id;
    }
}
