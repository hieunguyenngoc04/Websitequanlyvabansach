<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = \App\Models\Book::where('is_active', 1)
            ->with(['author', 'categories'])
            ->orderBy('view_count', 'desc')
            ->take(10)
            ->get();

        $newBooks = \App\Models\Book::where('is_active', 1)
            ->with(['author', 'categories'])
            ->latest()
            ->take(10)
            ->get();

        $categories = \App\Models\Category::where('is_active', 1)
            ->whereNull('parent_id')
            ->withCount('books')
            ->get();

        // Get dynamic category sections for home page
        $categorySections = \App\Models\Category::where('is_active', 1)
            ->whereNull('parent_id')
            ->with(['books' => function($q) {
                $q->where('is_active', 1)->take(5);
            }, 'books.author'])
            ->take(4)
            ->get();

        return view('client.home.index', compact(
            'featuredBooks', 
            'newBooks', 
            'categories', 
            'categorySections'
        ));
    }
}
