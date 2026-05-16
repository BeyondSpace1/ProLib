<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('welcome', compact('projects'));
    }

    public function dashboard()
    {
        $projects = auth()->user()->projects()->latest()->get();
        return view('dashboard', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('project', compact('project'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'student_name' => 'required|string|max:255',
            'student_contact' => 'required|string|max:255',
            'github_url' => 'nullable|url',
            'demo_url' => 'nullable|url',
            'tech_stack' => 'required|string', // Comma separated string from input
        ]);

        $validated['user_id'] = auth()->id();
        
        // Process tech_stack string into array
        $validated['tech_stack'] = array_map('trim', explode(',', $request->tech_stack));

        Project::create($validated);

        return redirect()->route('dashboard')->with('success', 'Project uploaded successfully!');
    }
}
