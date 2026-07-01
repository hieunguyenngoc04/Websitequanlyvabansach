<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::filter($request->only(['search', 'status', 'date_from', 'date_to']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|max:50|unique:promotions,code',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->has('is_active');
        Promotion::create($validated + $request->only('description', 'max_discount_amount'));

        return redirect()->route('admin.promotions.index')->with('success', 'Đã thêm mã khuyến mãi mới!');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'code' => 'required|max:50|unique:promotions,code,' . $promotion->id,
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $promotion->update($validated + $request->only('description', 'max_discount_amount'));

        return redirect()->route('admin.promotions.index')->with('success', 'Đã cập nhật mã khuyến mãi!');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Đã xóa mã khuyến mãi!');
    }
}