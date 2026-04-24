<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Models\Project;

/*
|--------------------------------------------------------------------------
| FRONT SITE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('Acceuil');
});

Route::get('/projet', [ProjectController::class, 'index']);

Route::get('/projet/{slug}', [ProjectController::class, 'show']);

Route::get('/contact', function () {
    return view('contact');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $projects = Project::all();
    return view('dashboard', compact('projects'));
});

Route::post('/admin/projects/store', [ProjectController::class, 'store']);

Route::post('/admin/projects/{id}/update', [ProjectController::class, 'update']);

Route::delete('/admin/projects/{id}', [ProjectController::class, 'destroy']);