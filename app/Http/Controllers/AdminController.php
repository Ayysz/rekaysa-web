<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projects as Project;

class AdminController extends Controller
{
    public function index()
    {
        $project = Project::latest()->get();
        return view('pages.admin.index', [
            'project' => $project,
        ]);
    }
}
