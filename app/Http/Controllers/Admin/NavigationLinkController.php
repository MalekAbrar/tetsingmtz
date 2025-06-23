<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationLink;
use Illuminate\Http\Request;

class NavigationLinkController extends Controller
{
    // app/Http/Controllers/Admin/NavigationLinkController.php

public function index()
{
    $navLinks = NavigationLink::whereNull('parent_id')->with('children')->orderBy('order')->get();
    return view('admin.navigation.index', compact('navLinks'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'label' => 'required|string',
        'url' => 'nullable|string',
        'parent_id' => 'nullable|exists:navigation_links,id',
        'order' => 'nullable|integer',
    ]);

    NavigationLink::create($data);

    return back()->with('success', 'Link added!');
}

public function destroy($id)
{
    NavigationLink::destroy($id);
    return back()->with('success', 'Link deleted.');
}

}
