<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Profile
        $profile = Profile::first() ?? (object)[
            'full_name' => 'Your Name',
            'headline' => 'Professional Title',
            'bio' => 'Your bio here',
            'email' => null,
            'phone' => null,
            'location' => null,
            'photo' => null,
            'job_title' => 'Professional'
        ];
        
        // Projects - Dikelompokkan berdasarkan category
        $allProjects = Project::orderBy('created_at', 'desc')->get();
        $projects = [
            'Data Analyst' => $allProjects->where('category', 'Data Analyst'),
            'UI/UX Design' => $allProjects->where('category', 'UI/UX Design'),
            'Web Development' => $allProjects->where('category', 'Web Development'),
            'Other' => $allProjects->whereNotIn('category', ['Data Analyst', 'UI/UX Design', 'Web Development'])
        ];
        
        // Skills - Dikelompokkan berdasarkan category
        $allSkills = Skill::orderBy('level', 'desc')->get();
        $skills = [
            'Data Analytics' => $allSkills->where('category', 'Data Analytics'),
            'UI/UX Design' => $allSkills->whereIn('category', ['UI/UX Design', 'UI/UX Research']),
            'Web Development' => $allSkills->where('category', 'Web Development'),
            'Graphic Design' => $allSkills->where('category', 'Graphic Design')
        ];
        
        // Experiences - Dikelompokkan berdasarkan tahun
        $allExperiences = Experience::orderBy('start_date', 'desc')->get();
        $experiences = $allExperiences->groupBy(function($item) {
            return \Carbon\Carbon::parse($item->start_date)->format('Y');
        });
        
        $certificates = Certificate::orderBy('issue_date', 'desc')->get();
        
        // Settings
        $settingsData = Setting::pluck('value', 'key');
        $settings = [
            'site_name' => $settingsData['site_name'] ?? 'Portfolio',
            'site_description' => $settingsData['site_description'] ?? '',
            'hero_title' => $settingsData['hero_title'] ?? 'Welcome',
            'social_linkedin' => $settingsData['social_linkedin'] ?? null,
            'social_github' => $settingsData['social_github'] ?? null,
            'social_instagram' => $settingsData['social_instagram'] ?? null,
            'social_behance' => $settingsData['social_behance'] ?? null,
        ];

        return view('home', compact(
            'profile',
            'skills',
            'projects',
            'experiences',
            'certificates',
            'settings'
        ));
    }
}