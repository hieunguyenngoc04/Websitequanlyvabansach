<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_active', true)->latest()->paginate(9);
        return view('client.news.index', compact('news'));
    }

    public function show($slug)
    {
        $article = News::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $article->increment('view_count');
        
        $relatedNews = News::where('id', '!=', $article->id)
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('client.news.show', compact('article', 'relatedNews'));
    }
}
