<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        // Mark all unread reviews as read
        Review::where('is_read', false)->update(['is_read' => true]);

        $reviews = Review::with(['user', 'book'])
            ->filter($request->only(['search', 'rating', 'is_approved']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleApproval(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);
        return redirect()->back()->with('success', 'Đã cập nhật trạng thái hiển thị đánh giá!');
    }

    public function reply(Request $request, Review $review)
    {
        $request->validate(['admin_reply' => 'required|string']);
        $review->update(['admin_reply' => $request->admin_reply]);
        return redirect()->back()->with('success', 'Đã lưu phản hồi cho đánh giá!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', 'Đã xóa đánh giá!');
    }
}
