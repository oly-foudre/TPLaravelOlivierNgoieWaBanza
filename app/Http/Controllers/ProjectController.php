<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        // 🔹 création du projet
        $project = new Project();

        $project->title = $request->title;
        $project->subtitle = $request->subtitle;
        $project->description = $request->description;
        $project->status = $request->status;
        $project->tools = $request->tools;
        $project->live_demo = $request->live_demo;

        // 🔹 slug automatique
        $project->slug = Str::slug($request->title);

        // 📁 dossier upload
        $uploadPath = 'uploads';

        // 🔹 IMAGE CARTE
        if ($request->hasFile('image_card')) {
            $file = $request->file('image_card');
            $name = time() . '_card.' . $file->getClientOriginalExtension();
            $file->move(public_path($uploadPath), $name);
            $project->image_card = $name;
        }

        // 🔹 CAROUSEL 1
        if ($request->hasFile('carousel_1')) {
            $file = $request->file('carousel_1');
            $name = time() . '_1.' . $file->getClientOriginalExtension();
            $file->move(public_path($uploadPath), $name);
            $project->carousel_1 = $name;
        }

        // 🔹 CAROUSEL 2
        if ($request->hasFile('carousel_2')) {
            $file = $request->file('carousel_2');
            $name = time() . '_2.' . $file->getClientOriginalExtension();
            $file->move(public_path($uploadPath), $name);
            $project->carousel_2 = $name;
        }

        // 🔹 CAROUSEL 3
        if ($request->hasFile('carousel_3')) {
            $file = $request->file('carousel_3');
            $name = time() . '_3.' . $file->getClientOriginalExtension();
            $file->move(public_path($uploadPath), $name);
            $project->carousel_3 = $name;
        }

        // 💾 sauvegarde DB
        $project->save();

        // 🔁 retour dashboard
        return redirect()->back()->with('success', 'Projet ajouté avec succès');
    }
    
    public function update(Request $request, $id)
{
    $project = Project::findOrFail($id);

    $project->title = $request->title;
    $project->subtitle = $request->subtitle;
    $project->description = $request->description;
    $project->status = $request->status;
    $project->tools = $request->tools;
    $project->live_demo = $request->live_demo;
    $project->slug = $request->slug;

    $project->save();

    return redirect()->back()->with('success', 'Projet modifié avec succès');
}
public function destroy($id)
{
    $project = Project::findOrFail($id);

    // supprimer images si existent
    @unlink(public_path('uploads/' . $project->image_card));
    @unlink(public_path('uploads/' . $project->carousel_1));
    @unlink(public_path('uploads/' . $project->carousel_2));
    @unlink(public_path('uploads/' . $project->carousel_3));

    $project->delete();

    return redirect()->back()->with('success', 'Projet supprimé');
}
public function show($slug)
{
    $project = Project::where('slug', $slug)->firstOrFail();

    return view('project.show', compact('project'));
}

public function index()
{
    $projects = Project::latest()->get();

    return view('projet', compact('projects'));
}

}

