<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'total_orders' => \App\Models\Order::where('user_id', $user->id)->count(),
            'total_spent' => \App\Models\Order::where('user_id', $user->id)
                ->where('status', 'delivered')
                ->sum('total_amount'),
            'pending_orders' => \App\Models\Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'wishlist_count' => \App\Models\Wishlist::where('user_id', $user->id)->count(),
        ];

        $recentOrders = \App\Models\Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('client.profile.dashboard', compact('user', 'stats', 'recentOrders'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('client.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.digits' => 'Số điện thoại phải gồm đúng 10 chữ số.',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'address'));

        return redirect()->back()->with('success', 'Thông tin cá nhân đã được cập nhật.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Mật khẩu đã được thay đổi thành công.');
    }
}