<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;   // ← WAJIB!
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index() {
        $projects = Project::all();
        return view('admin.projects.index', compact('projects'));
    }

    public function create() {
        return view('admin.projects.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required',
            'short_desc' => 'required',
            'description' => 'nullable',
            'category' => 'required',
            'thumbnail' => 'image|nullable',
            'tech_stack' => 'nullable',
            'link_demo' => 'nullable',
            'link_github' => 'nullable',
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->thumbnail->store('projects');
        }

        $project = Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success','Project created');
    }

    public function edit(Project $project) {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project) {
        $data = $request->validate([
            'title' => 'required',
            'short_desc' => 'required',
            'description' => 'nullable',
            'category' => 'required',
            'thumbnail' => 'image|nullable',
            'tech_stack' => 'nullable',
            'link_demo' => 'nullable',
            'link_github' => 'nullable',
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->thumbnail->store('projects');
        }

        $project->update($data);

        return back()->with('success','Project updated');
    }

    public function destroy(Project $project) {
        $project->delete();
        return back()->with('success','Project deleted');
    }
}

