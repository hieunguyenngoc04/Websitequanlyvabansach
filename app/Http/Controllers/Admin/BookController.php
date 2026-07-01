<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with(['author', 'publisher', 'categories'])
            ->filter($request->only(['search', 'category_id', 'author_id', 'publisher_id', 'status', 'stock', 'trash']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();

        return view('admin.books.index', compact('books', 'authors', 'publishers', 'categories'));
    }

    public function export(Request $request)
    {
        $books = Book::with(['author', 'publisher', 'categories'])
            ->filter($request->only(['search', 'category_id', 'author_id', 'publisher_id', 'status', 'stock']))
            ->latest()
            ->get();

        $filename = "books_export_" . date('Ymd_His') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($books) {
            $file = fopen('php://output', 'w');
            // Byte Order Mark (BOM) for Excel
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, ['ID', 'Tên sách', 'SKU', 'Tác giả', 'Nhà xuất bản', 'Giá gốc', 'Giá bán', 'Số lượng', 'Trạng thái']);

            foreach ($books as $book) {
                fputcsv($file, [
                    $book->id,
                    $book->title,
                    $book->sku,
                    $book->author->name ?? 'N/A',
                    $book->publisher->name ?? 'N/A',
                    $book->original_price,
                    $book->selling_price,
                    $book->stock_quantity,
                    $book->is_active ? 'Hoạt động' : 'Ẩn'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Chuẩn hoá danh sách danh mục trước khi sync.
     * Với mỗi danh mục con được chọn, tự động bổ sung danh mục cha của nó
     * để dữ liệu pivot luôn nhất quán (sách thuộc con thì cũng thuộc cha).
     */
    private function normalizeCategoryIds(array $categoryIds): array
    {
        $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));

        $parentIds = Category::whereIn('id', $categoryIds)
            ->whereNotNull('parent_id')
            ->pluck('parent_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return array_values(array_unique(array_merge($categoryIds, $parentIds)));
    }

    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('admin.books.form', compact('authors', 'publishers', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'original_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'publication_year' => 'nullable|integer',
            'pages' => 'nullable|integer',
            'sku' => 'nullable|unique:books,sku',
            'isbn' => 'nullable|unique:books,isbn',
            'cover_image_file' => 'nullable|image|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:2048',
            'categories' => 'required|array',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($request->title);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('cover_image_file')) {
            $path = $request->file('cover_image_file')->store('books', 'public');
            $validated['cover_image'] = $path;
        }

        $book = Book::create($validated);
        $book->categories()->sync($this->normalizeCategoryIds($request->categories));

        // Handle Gallery Images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('books/gallery', 'public');
                $book->images()->create([
                    'image_url' => $path,
                ]);
            }
        }

        return redirect()->route('admin.books.index')->with('success', 'Đã thêm sách mới thành công!');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('admin.books.form', compact('book', 'authors', 'publishers', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'original_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'publication_year' => 'nullable|integer',
            'pages' => 'nullable|integer',
            'sku' => 'nullable|unique:books,sku,' . $book->id,
            'isbn' => 'nullable|unique:books,isbn,' . $book->id,
            'cover_image_file' => 'nullable|image|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:2048',
            'categories' => 'required|array',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($request->title);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('cover_image_file')) {
            // Delete old image if exists
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image_file')->store('books', 'public');
            $validated['cover_image'] = $path;
        }

        $book->update($validated);
        $book->categories()->sync($this->normalizeCategoryIds($request->categories));

        // Handle Gallery Images (Append new ones)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('books/gallery', 'public');
                $book->images()->create([
                    'image_url' => $path,
                ]);
            }
        }

        return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật thông tin sách!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function restore($id)
    {
        $book = Book::withTrashed()->findOrFail($id);
        $book->restore();
        return redirect()->route('admin.books.index')->with('success', 'Đã khôi phục sách!');
    }

    public function forceDelete($id)
    {
        $book = Book::withTrashed()->findOrFail($id);
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->forceDelete();
        return redirect()->route('admin.books.index', ['trash' => 'only'])->with('success', 'Đã xóa vĩnh viễn sách!');
    }

    public function bulkAction(Request $request)
    {
        $ids = $request->ids;
        $action = $request->action;

        if (!$ids || !$action) {
            return back()->with('error', 'Vui lòng chọn ít nhất một mục.');
        }

        switch ($action) {
            case 'delete':
                 Book::whereIn('id', $ids)->delete();
                $message = 'Đã chuyển ' . count($ids) . ' mục vào thùng rác.';
                break;
            case 'restore':
                Book::withTrashed()->whereIn('id', $ids)->restore();
                $message = 'Đã khôi phục ' . count($ids) . ' mục.';
                break;
            case 'force_delete':
                foreach (Book::withTrashed()->whereIn('id', $ids)->get() as $book) {
                    if ($book->cover_image) {
                        Storage::disk('public')->delete($book->cover_image);
                    }
                    $book->forceDelete();
                }
                $message = 'Đã xóa vĩnh viễn ' . count($ids) . ' mục.';
                break;
            case 'activate':
                Book::whereIn('id', $ids)->update(['is_active' => true]);
                $message = 'Đã hiển thị ' . count($ids) . ' mục.';
                break;
            case 'deactivate':
                Book::whereIn('id', $ids)->update(['is_active' => false]);
                $message = 'Đã ẩn ' . count($ids) . ' mục.';
                break;
            default:
                return back()->with('error', 'Hành động không hợp lệ.');
        }

        return back()->with('success', $message);
    }
}