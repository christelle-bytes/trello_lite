<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ProjectsController extends Controller
{
   public function index(){
    $projects = Projects::with(['user'])->latest()->get();

    return Inertia::render("projet/Index", ["projects"=> $projects]);
   }

   public function create(){
      return Inertia::render("projet/Create");
   }

   public function store(Request $request){
         $request->validate([
            'nom'=>'required'

         ]);

         $project=Projects::create([
            'nom'=>$request->nom,
            'user_id'=>Auth::id(),
         ]);
         return redirect()->route('project.index');
   }


}
