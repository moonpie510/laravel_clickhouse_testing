<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()->get();
        Cache::driver('database')->put('test', 'hello world');
        $cache = Cache::driver('database')->get('test');

        return response()->json($cache);
    }

    public function show(int $id)
    {
        $post = Post::query()->find($id);

        return response()->json($post);
    }
}
