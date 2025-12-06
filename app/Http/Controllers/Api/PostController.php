<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        return Post::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $post = $request->user()->posts()->create($validated);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post,
        ], 201);
    }

    public function show(Post $post)
    {
        return $post;
    }

    public function update(Request $request, Post $post)
    {
        $user = $request->user();

        if ($post->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $post->update($request->only('title', 'content'));
        return $post;
    }

    public function destroy(Post $post, Request $request)
    {
        $user = request()->user();

        if ($user->id !== $post->user_id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $post->delete();
        return response()->json([
            'message' => 'Post deleted successfully',
        ], 200);
    }
}
