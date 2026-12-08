<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'Total Artikel' => Post::count(),
            'Terbit' => Post::published()->count(),
            'Draft' => Post::where('is_published', false)->count(),
            'Kategori' => Category::count(),
        ];
        $recentPosts = Post::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts'));
    }
}
