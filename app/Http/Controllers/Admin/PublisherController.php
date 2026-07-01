<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $publishers = Publisher::filter($request->only(['search', 'trash']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.publishers.index', compact('publishers'));
    }

    public function create()
    {
        return view('admin.publishers.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable|max:255',
            'phone' => 'nullable|max:255',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable',
        ]);
        $validated['slug'] = Str::slug($request->name);
        Publisher::create($validated);
        return redirect()->route('admin.publishers.index')->with('success', 'Đã thêm nhà xuất bản!');
    }

    public function edit(Publisher $publisher)
    {
        return view('admin.publishers.form', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable|max:255',
            'phone' => 'nullable|max:255',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable',
        ]);
        $validated['slug'] = Str::slug($request->name);
        $publisher->update($validated);
        return redirect()->route('admin.publishers.index')->with('success', 'Đã cập nhật nhà xuất bản!');
    }

    public function destroy(Publisher $publisher)
    {
        // Safety Gate: Check for related books
        if ($publisher->books()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa nhà xuất bản này vì đang có sách thuộc đơn vị này. Vui lòng chuyển hoặc xóa sách trước.');
        }

        $publisher->delete();
        return redirect()->route('admin.publishers.index')->with('success', 'Đã chuyển nhà xuất bản vào thùng rác!');
    }

    public function restore($id)
    {
        $publisher = Publisher::withTrashed()->findOrFail($id);
        $publisher->restore();
        return redirect()->route('admin.publishers.index')->with('success', 'Đã khôi phục nhà xuất bản!');
    }

    public function forceDelete($id)
    {
        $publisher = Publisher::withTrashed()->findOrFail($id);
        
        // Safety Gate: Even for force delete
        if ($publisher->books()->exists()) {
            return redirect()->back()->with('error', 'Không thể xóa vĩnh viễn nhà xuất bản này vì đang có sách liên quan.');
        }

        $publisher->forceDelete();
        return redirect()->route('admin.publishers.index', ['trash' => 'only'])->with('success', 'Đã xóa vĩnh viễn nhà xuất bản!');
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
                foreach (\App\Models\Publisher::whereIn('id', $ids)->get() as $publisher) {
                    if (!$publisher->books()->exists()) {
                        $publisher->delete();
                    }
                }
                $message = 'Đã chuyển các mục hợp lệ vào thùng rác (không xóa mục đang có liên kết).';
                break;
            case 'restore':
                \App\Models\Publisher::withTrashed()->whereIn('id', $ids)->restore();
                $message = 'Đã khôi phục ' . count($ids) . ' mục.';
                break;
            default:
                return back()->with('error', 'Hành động không hợp lệ.');
        }

        return back()->with('success', $message);
    }
}
