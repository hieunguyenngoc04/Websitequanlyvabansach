<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::with('parent')
            ->filter($request->only(['search', 'status', 'trash']))
            ->latest()
            ->paginate(10)
            ->withQueryString();
            
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->get();
        return view('admin.categories.form', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($request->name);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('icon_file')) {
            $path = $request->file('icon_file')->store('categories', 'public');
            $validated['icon_url'] = $path;
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Đã thêm danh mục mới!');
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('admin.categories.form', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($request->name);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('icon_file')) {
            if ($category->icon_url) {
                Storage::disk('public')->delete($category->icon_url);
            }
            $path = $request->file('icon_file')->store('categories', 'public');
            $validated['icon_url'] = $path;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật danh mục!');
    }

    public function destroy(Category $category)
    {
        // Safety Gate: Check for related books
        if ($category->books()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa danh mục này vì đang có sách thuộc danh mục này. Vui lòng chuyển hoặc xóa sách trước.');
        }

        // Safety Gate: Check for child categories
        if ($category->children()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa danh mục này vì đang có các danh mục con. Vui lòng xóa hoặc chuyển các danh mục con trước.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Đã chuyển danh mục vào thùng rác!');
    }

    public function restore($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('admin.categories.index')->with('success', 'Đã khôi phục danh mục!');
    }

    public function forceDelete($id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        // Safety Gate: Even for force delete
        if ($category->books()->exists() || $category->children()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa vĩnh viễn danh mục này vì đang có dữ liệu liên quan.');
        }

        if ($category->icon_url) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($category->icon_url);
        }

        $category->forceDelete();
        return redirect()->route('admin.categories.index', ['trash' => 'only'])->with('success', 'Đã xóa vĩnh viễn danh mục!');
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
                foreach (\App\Models\Category::whereIn('id', $ids)->get() as $category) {
                    if (!$category->books()->exists() && !$category->children()->exists()) {
                        $category->delete();
                    }
                }
                $message = 'Đã chuyển các mục hợp lệ vào thùng rác (không xóa mục đang có liên kết).';
                break;
            case 'restore':
                \App\Models\Category::withTrashed()->whereIn('id', $ids)->restore();
                $message = 'Đã khôi phục ' . count($ids) . ' mục.';
                break;
            case 'activate':
                \App\Models\Category::whereIn('id', $ids)->update(['is_active' => true]);
                $message = 'Đã hiển thị ' . count($ids) . ' mục.';
                break;
            case 'deactivate':
                \App\Models\Category::whereIn('id', $ids)->update(['is_active' => false]);
                $message = 'Đã ẩn ' . count($ids) . ' mục.';
                break;
            default:
                return back()->with('error', 'Hành động không hợp lệ.');
        }

        return back()->with('success', $message);
    }
}
