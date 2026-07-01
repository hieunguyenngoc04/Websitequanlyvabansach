<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'recent_orders' => Order::with('user')->latest()->take(5)->get(),
            'low_stock_books' => Book::where('stock_quantity', '<=', 10)->latest()->limit(5)->get(),
            'top_sellers' => Book::select('books.*')
                ->join('order_items', 'books.id', '=', 'order_items.book_id')
                ->selectRaw('SUM(order_items.quantity) as total_sold')
                ->groupBy(
                    'books.id', 'books.title', 'books.slug', 'books.author_id', 'books.publisher_id', 
                    'books.sku', 'books.isbn', 'books.summary', 'books.description', 
                    'books.original_price', 'books.selling_price', 'books.stock_quantity', 
                    'books.cover_image', 'books.publication_year', 'books.pages', 
                    'books.format', 'books.weight', 'books.dimensions', 'books.view_count',
                    'books.is_active', 'books.created_at', 'books.updated_at', 'books.deleted_at'
                )
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
