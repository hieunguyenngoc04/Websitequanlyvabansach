<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $query = Wishlist::where('user_id', Auth::id())
            ->with('book.author');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('book', function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhereHas('author', function($aq) use ($search) {
                      $aq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $wishlist = $query->latest()
            ->paginate(5)
            ->withQueryString();
            
        return view('client.wishlist.index', compact('wishlist'));
    }

    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để thực hiện.'], 401);
        }

        $bookId = $request->book_id;
        $wishlist = Wishlist::where('user_id', Auth::id())->where('book_id', $bookId)->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['success' => true, 'action' => 'removed', 'message' => 'Đã xóa khỏi danh sách yêu thích']);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'book_id' => $bookId
            ]);
            return response()->json(['success' => true, 'action' => 'added', 'message' => 'Đã thêm vào danh sách yêu thích']);
        }
    }
}
