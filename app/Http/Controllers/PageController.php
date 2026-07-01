<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $about_content = Setting::where('key', 'about_content')->first()->value ?? 'Đang cập nhật...';
        return view('client.pages.about', compact('about_content'));
    }

    public function stores()
    {
        $store_system_content = Setting::where('key', 'store_system_content')->first()->value ?? 'Đang cập nhật...';
        return view('client.pages.stores', compact('store_system_content'));
    }
}
