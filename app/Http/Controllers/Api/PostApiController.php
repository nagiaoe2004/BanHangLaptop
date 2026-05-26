<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostApiController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::where('is_published', true)->latest()->paginate(10);

        return response()->json($posts);
    }
}
