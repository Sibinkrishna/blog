<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::whereNotNull('published_at')->paginate(10);
    }

    // GET /api/posts/{slug}
    public function show($slug)
    {
        return Post::where('slug', $slug)->firstOrFail();
    }

    // POST /api/posts
    public function store(Request $request)
    {
        // dd('yes');
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $post = Post::create($validated);

        return response()->json($post, 201);
    }

    // PUT /api/posts/{slug}
    public function update(Request $request, $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'published_at' => 'nullable|date',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $post->update($validated);

        return response()->json($post);
    }

    // DELETE /api/posts/{slug}
    public function destroy($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $post->delete();

        return response()->json(['message' => 'Post deleted']);
    }
}