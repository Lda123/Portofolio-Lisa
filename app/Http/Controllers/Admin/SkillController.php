<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index() {
        $skills = Skill::all();
        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'level' => 'required|integer',
            'category' => 'required'
        ]);
        Skill::create($data);
        return back()->with('success','Skill added');
    }

    public function update(Request $request, Skill $skill) {
        $data = $request->validate([
            'name' => 'required',
            'level' => 'required|integer',
            'category' => 'required'
        ]);
        $skill->update($data);
        return back()->with('success','Skill updated');
    }

    public function destroy(Skill $skill) {
        $skill->delete();
        return back()->with('success','Skill deleted');
    }
}
