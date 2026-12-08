<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')->latest()->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return $this->form(new Post);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel ditambahkan.');
    }

    public function edit(Post $post)
    {
        return $this->form($post);
    }

    public function update(Request $request, Post $post)
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.index')->with('success', 'Artikel diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return back()->with('success', 'Artikel dihapus.');
    }

    private function form(Post $post)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.form', compact('post', 'categories'));
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['is_published'] ? ($post?->published_at ?? now()) : null;

        // Slug hanya dibuat ulang jika judul berubah
        if (! $post || $post->title !== $data['title']) {
            $base = Str::slug($data['title']) ?: 'artikel';
            $slug = $base;
            for ($i = 2; Post::where('slug', $slug)->where('id', '!=', $post?->id ?? 0)->exists(); $i++) {
                $slug = "$base-$i";
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('image')) {
            if ($post?->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
