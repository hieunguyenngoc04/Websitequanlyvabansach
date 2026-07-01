<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    private function filterBooks(Request $request, $baseQuery)
    {
        $query = $baseQuery->with(['author', 'categories', 'publisher']);

        // Search by title, SKU, ISBN, author name, or publisher name
        if ($request->filled('tim-kiem')) {
            $search = $request->get('tim-kiem');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%')
                  ->orWhereHas('author', function($a) use ($search) {
                      $a->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('publisher', function($p) use ($search) {
                      $p->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter by Category
        if ($request->filled('danh-muc')) {
            $categoryIds = is_array($request->get('danh-muc')) ? $request->get('danh-muc') : [$request->get('danh-muc')];
            $categoryIds = array_map('intval', $categoryIds);

            // Nếu một danh mục cha được chọn cùng với (ít nhất một) danh mục con của nó,
            // thì bỏ danh mục cha ra khỏi bộ lọc để danh mục con thu hẹp kết quả,
            // thay vì cha "kéo" tất cả sách của mọi danh mục con vào.
            $selectedChildrenParents = \App\Models\Category::whereIn('id', $categoryIds)
                ->whereNotNull('parent_id')
                ->pluck('parent_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $effectiveIds = array_values(array_diff($categoryIds, $selectedChildrenParents));

            // Phòng trường hợp chỉ chọn mỗi danh mục cha (không chọn con nào)
            if (empty($effectiveIds)) {
                $effectiveIds = $categoryIds;
            }

            $query->whereHas('categories', function($q) use ($effectiveIds) {
                $q->whereIn('categories.id', $effectiveIds);
            });
        }

        // Filter by Author
        if ($request->filled('tac-gia')) {
            $authorIds = is_array($request->get('tac-gia')) ? $request->get('tac-gia') : [$request->get('tac-gia')];
            $query->whereIn('author_id', $authorIds);
        }

        // Filter by Publisher
        if ($request->filled('nha-xuat-ban')) {
            $publisherIds = is_array($request->get('nha-xuat-ban')) ? $request->get('nha-xuat-ban') : [$request->get('nha-xuat-ban')];
            $query->whereIn('publisher_id', $publisherIds);
        }

        // Filter by Format (Paperback, Hardcover)
        if ($request->filled('hinh-thuc')) {
            $formats = is_array($request->get('hinh-thuc')) ? $request->get('hinh-thuc') : [$request->get('hinh-thuc')];
            $query->whereIn('format', $formats);
        }

        // Filter by Stock Status
        if ($request->filled('trang-thai')) {
            $status = $request->get('trang-thai');
            if ($status === 'con-hang') {
                $query->where('stock_quantity', '>', 0);
            }
        }

        // Filter by Price Range
        if ($request->filled('gia-min')) {
            $query->where('selling_price', '>=', $request->get('gia-min'));
        }
        if ($request->filled('gia-max')) {
            $query->where('selling_price', '<=', $request->get('gia-max'));
        }

        // Filter by Promotion
        if ($request->filled('khuyen-mai') && $request->get('khuyen-mai') == 1) {
            $query->whereColumn('selling_price', '<', 'original_price');
        }

        // Sorting
        if ($request->filled('sap-xep')) {
            $sort = $request->get('sap-xep');
            switch ($sort) {
                case 'gia-tang': $query->orderBy('selling_price', 'asc'); break;
                case 'gia-giam': $query->orderBy('selling_price', 'desc'); break;
                case 'ten-az': $query->orderBy('title', 'asc'); break;
                case 'moi-nhat': $query->latest(); break;
                case 'ban-chay': $query->orderBy('view_count', 'desc'); break;
                default: $query->latest(); break;
            }
        } else {
            $query->latest();
        }

        return $query->paginate(16)->withQueryString();
    }

    public function index(Request $request)
    {
        $baseQuery = \App\Models\Book::where('is_active', 1);
        $books = $this->filterBooks($request, $baseQuery);
        
        $categories = \App\Models\Category::where('is_active', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        $publishers = \App\Models\Publisher::all();
        $authors = \App\Models\Author::all();

        return view('client.books.index', compact('books', 'categories', 'publishers', 'authors'));
    }

    public function show($slug)
    {
        $book = \App\Models\Book::where('slug', $slug)
            ->where('is_active', 1)
            ->with(['author', 'publisher', 'categories', 'images', 'reviews.user'])
            ->firstOrFail();

        // Tăng lượt xem
        $book->increment('view_count');

        $relatedBooks = \App\Models\Book::where('is_active', 1)
            ->where('id', '!=', $book->id)
            ->whereHas('categories', function($q) use ($book) {
                $q->whereIn('categories.id', $book->categories->pluck('id'));
            })
            ->take(4)
            ->get();

        return view('client.books.show', compact('book', 'relatedBooks'));
    }

    public function category(Request $request, $slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        
        $baseQuery = $category->books()->where('is_active', 1);
        $books = $this->filterBooks($request, $baseQuery);

        $categories = \App\Models\Category::where('is_active', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        $publishers = \App\Models\Publisher::all();
        $authors = \App\Models\Author::all();

        return view('client.books.index', compact('books', 'category', 'categories', 'publishers', 'authors'));
    }

    public function author(Request $request, $slug)
    {
        $author = \App\Models\Author::where('slug', $slug)->firstOrFail();
        
        $baseQuery = $author->books()->where('is_active', 1);
        $books = $this->filterBooks($request, $baseQuery);

        $categories = \App\Models\Category::where('is_active', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        $publishers = \App\Models\Publisher::all();
        $authors = \App\Models\Author::all();

        return view('client.books.index', compact('books', 'author', 'categories', 'publishers', 'authors'));
    }
}