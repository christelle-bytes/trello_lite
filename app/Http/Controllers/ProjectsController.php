<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectsController extends Controller
{
   public function index(){
    $projects = Projects::with(['user'])->latest()->get();

    return Inertia::render("projet/Index", ["projects"=> $projects]);
   }
}
