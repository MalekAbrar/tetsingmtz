<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;
use App\Models\AboutCard;

class AboutSectionController extends Controller
{
    public function index()
    {
        $sections = AboutSection::all();
        return view('admin.about_sections.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.about_sections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'main_title' => 'required|string|max:255',
            'description' => 'required|string',
            'cards' => 'array|required|min:1',
            'cards.*.number' => 'required|string|max:50',
            'cards.*.title' => 'required|string|max:255',
            'cards.*.description' => 'nullable|string',
            'cards.*.color' => 'nullable|string|max:50',
        ]);

        $section = AboutSection::create([
            'main_title' => $request->main_title,
            'description' => $request->description,
        ]);

        foreach ($request->cards as $card) {
            $section->cards()->create([
                'number' => $card['number'],
                'title' => $card['title'],
                'description' => $card['description'] ?? null,
                'color' => $card['color'] ?? null,
            ]);
        }

        return redirect()->route('about-sections.index')->with('success', 'About section created successfully.');
    }

    public function edit($id)
    {
        $section = AboutSection::with('cards')->findOrFail($id);
        return view('admin.about_sections.edit', compact('section'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'main_title' => 'required|string|max:255',
            'description' => 'required|string',
            'cards' => 'array',
            'cards.*.number' => 'required|string|max:50',
            'cards.*.title' => 'required|string|max:255',
            'cards.*.description' => 'nullable|string',
            'cards.*.color' => 'nullable|string|max:50',
        ]);

        $section = AboutSection::findOrFail($id);
        $section->update([
            'main_title' => $request->main_title,
            'description' => $request->description,
        ]);

        if ($request->has('cards')) {
            foreach ($request->cards as $cardId => $data) {
                AboutCard::where('id', $cardId)->update([
                    'number' => $data['number'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'color' => $data['color'],
                ]);
            }
        }

        return redirect()->back()->with('success', 'About section updated successfully.');
    }
}
