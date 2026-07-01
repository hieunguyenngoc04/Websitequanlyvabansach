<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $authors = Author::filter($request->only(['search', 'trash']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.authors.index', compact('authors'));
    }

    public function create()
    {
        return view('admin.authors.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'nationality' => 'nullable|max:255',
            'biography' => 'nullable',
        ]);
        $validated['slug'] = Str::slug($request->name);
        Author::create($validated);
        return redirect()->route('admin.authors.index')->with('success', 'Đã thêm tác giả!');
    }

    public function edit(Author $author)
    {
        return view('admin.authors.form', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'nationality' => 'nullable|max:255',
            'biography' => 'nullable',
        ]);
        $validated['slug'] = Str::slug($request->name);
        $author->update($validated);
        return redirect()->route('admin.authors.index')->with('success', 'Đã cập nhật tác giả!');
    }

    public function destroy(Author $author)
    {
        // Safety Gate: Check for related books
        if ($author->books()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa tác giả này vì đang có sách thuộc quyền sở hữu của họ. Vui lòng chuyển hoặc xóa sách trước.');
        }

        $author->delete();
        return redirect()->route('admin.authors.index')->with('success', 'Đã chuyển tác giả vào thùng rác!');
    }

    public function restore($id)
    {
        $author = Author::withTrashed()->findOrFail($id);
        $author->restore();
        return redirect()->route('admin.authors.index')->with('success', 'Đã khôi phục tác giả!');
    }

    public function forceDelete($id)
    {
        $author = Author::withTrashed()->findOrFail($id);
        
        // Safety Gate: Even for force delete
        if ($author->books()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa vĩnh viễn tác giả này vì đang có sách liên quan.');
        }

        $author->forceDelete();
        return redirect()->route('admin.authors.index', ['trash' => 'only'])->with('success', 'Đã xóa vĩnh viễn tác giả!');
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
                foreach (\App\Models\Author::whereIn('id', $ids)->get() as $author) {
                    if (!$author->books()->exists()) {
                        $author->delete();
                    }
                }
                $message = 'Đã chuyển các mục hợp lệ vào thùng rác (không xóa mục đang có liên kết).';
                break;
            case 'restore':
                \App\Models\Author::withTrashed()->whereIn('id', $ids)->restore();
                $message = 'Đã khôi phục ' . count($ids) . ' mục.';
                break;
            default:
                return back()->with('error', 'Hành động không hợp lệ.');
        }

        return back()->with('success', $message);
    }
}
