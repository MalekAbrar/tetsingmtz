<?php

namespace App\Http\Controllers;
use App\Models\Setting;
use App\Models\contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    $theme = Setting::first()?->theme ?? 'light';
    return view('frontend.home', compact('theme'));
}

public function contact(Request $request)
{
    $contact = contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    // Optionally return a response
     return redirect('/#contact')->with('success', 'Message sent successfully!');


}
public function data() {
    $contacts = Contact::orderBy('created_at', 'desc')->get(); // newest first
    return view('admin.contact', compact('contacts'));
}
     
}
