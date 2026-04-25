<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projects as Project;

class ProjectController extends Controller
{
    
    public function index() {
        
        $perPage = request()->query('data-per-page', 3);
        
        // $projects = Project::all();
        $projects = Project::paginate($perPage);
        
        return view("pages.project.index", ["projects" => $projects]);
    }
    
    public function show($id) {
        $enum = [
            'active' => 'primary',
            'complete' => 'success',
            'in_progress' => 'warning',
        ];
        
        $project = Project::findOrFail($id);
        $project['enum'] = $enum;
        
        return view('pages.project.show', ["project" => $project]);
    }
}
