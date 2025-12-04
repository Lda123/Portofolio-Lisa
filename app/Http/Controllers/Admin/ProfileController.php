<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required',
            'headline'  => 'required',
            'bio'       => 'required',
            'photo'     => 'image|nullable',
            'job_title' => 'nullable',
            'location'  => 'nullable',
            'email'     => 'required|email',
            'phone'     => 'nullable',
        ]);

        $profile = Profile::first();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->photo->store('profile');
        }

        $profile->update($data);
        return back()->with('success', 'Profile updated!');
    }
}
