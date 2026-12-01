<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $users = User::latest()->get();
        $posts = Post::with('user')->latest()->get();

        return view('admin.index', compact('users', 'posts'));
    }

    public function toggleUser(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back();
    }

    public function togglePost(Post $post)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $post->update(['is_blocked' => ! $post->is_blocked]);

        return back();
    }
}
