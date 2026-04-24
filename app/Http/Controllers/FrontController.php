<?php

namespace App\Http\Controllers;

use App\Models\Project;

class FrontController extends Controller
{
    // PAGE LISTE PROJETS
    public function projets()
    {
        $projects = Project::latest()->get();

        return view('projet', compact('projects'));
    }

    // PAGE DETAIL PROJET
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        return view('project_show', compact('project'));
    }
}