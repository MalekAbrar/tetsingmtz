<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use Storage;    

class ProjectController extends Controller
{
    public function index()
{
    $projects = Project::latest()->paginate(10);
    return view('admin.projects.index', compact('projects'));
}

public function create()
{
    return view('admin.projects.create');
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $path = $request->file('image')->store('projects', 'public');

    Project::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $path,
    ]);

    return redirect()->route('admin.projects.index')->with('success', 'Project added!');
}
public function edit($id)
{
    $project = Project::findOrFail($id);
    return view('admin.projects.edit', compact('project'));
}

   public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }

            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }
    public function show(Project $project)
{
    return view('admin.projects.show', compact('project'));
}

}
