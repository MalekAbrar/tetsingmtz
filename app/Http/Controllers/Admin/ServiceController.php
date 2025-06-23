<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
   public function index()
{
    $services = Service::latest()->get();
    return view('admin.services.index', compact('services'));
}

public function create()
{
    return view('admin.services.create');
}

public function store(Request $request)
{
    $request->validate([
        'icon' => 'required|string',
        'title' => 'required|string',
        'subtitle' => 'required|string',
        'description' => 'required|string',
    ]);

    Service::create($request->all());
    return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
}
}
