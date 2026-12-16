<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::with('user')->latest()->get();

        return response()->json($posts->map(fn (Post $post) => [
            'title' => $post->title,
            'author' => $post->user->name,
        ]));
    }
}
