<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;


class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $careers = Career::latest()->get();
        return view('admin.career.index', compact('careers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('admin.career.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image',
            'last_updated' => 'nullable'
        ]);

        $path = $request->file('image')->store('career', 'public');

        Career::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
            'last_updated' => $request->last_updated ?? now()->diffForHumans(),
        ]);

        return redirect()->route('admin.career.index')->with('success', 'Career added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       Career::findOrFail($id)->delete();
        return back()->with('success', 'Career deleted!');
    }
}