<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
   public function index()
{
    $query = Post::with('user')->latest();

    if (! auth()->check() || auth()->user()->role !== 'admin') {
        $query->where('is_blocked', false);
    }

    $posts = $query->get();

    return view('posts.index', compact('posts'));
}

    private function ensureNotBlocked(): void
    {
        if (auth()->check() && auth()->user()->is_blocked) {
            abort(403, 'Your account is blocked.');
        }
    }

    public function create()
    {
        $this->ensureNotBlocked();

        return view('posts.create');
    }

    public function store(Request $request)
    {
        $this->ensureNotBlocked();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect('/');
    }

    public function show(Post $post)
    {
        $post->load('user');

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->ensureNotBlocked();

        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->ensureNotBlocked();

        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update($validated);

        return redirect('/posts/' . $post->id);
    }

    public function destroy(Post $post)
    {
        $this->ensureNotBlocked();

        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $post->delete();

        return redirect('/');
    }

    
}