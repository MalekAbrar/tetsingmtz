<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::all();
    return view('admin.sliders.index', compact('sliders'));
        // return 'Slider index is working!';
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'image' => 'required|image',
        'title' => 'required|string',
        'subtitle' => 'required|string',
    ]);

    $imagePath = $request->file('image')->store('sliders', 'public');

    Slider::create([
        'image' => $imagePath,
        'title' => $request->title,
        'subtitle' => $request->subtitle,
    ]);

    return redirect()->route('admin.sliders.index')->with('success', 'Slider added.');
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
         $slider = Slider::findOrFail($id);
    return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'title' => 'required|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $slider = Slider::findOrFail($id);

    if ($request->hasFile('image')) {
        // Delete old image
        \Storage::delete('public/' . $slider->image);

        // Upload new image
        $imagePath = $request->file('image')->store('sliders', 'public');
        $slider->image = $imagePath;
    }

    $slider->title = $request->title;
    $slider->subtitle = $request->subtitle;
    $slider->save();

    return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $slider = Slider::findOrFail($id);
    Storage::delete('public/' . $slider->image); // optional: delete image
    $slider->delete();

    return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
