<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contact_info = [
            'email' => Setting::where('key', 'contact_email')->first()->value ?? '',
            'phone' => Setting::where('key', 'contact_phone')->first()->value ?? '',
            'address' => Setting::where('key', 'contact_address')->first()->value ?? '',
        ];
        return view('client.pages.contact', compact('contact_info'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|digits:10',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ], [
            'phone.digits' => 'Số điện thoại phải gồm đúng 10 chữ số.',
        ]);

        Contact::create($request->all());

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất có thể!');
    }
}