<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string', Rule::in(['all', ...Post::TYPES])],
        ]);

        $type = $validated['type'] ?? 'all';

        $posts = Post::query()
            ->published()
            ->ofType($type === 'all' ? null : $type)
            ->ordered()
            ->get();

        $featured = $posts->first();

        return view('posts.index', compact('posts', 'featured', 'type'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->where('slug', '!=', $post->slug)
            ->ordered()
            ->limit(3)
            ->get();

        return view('posts.show', compact('post', 'related'));
    }
}
