<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ProjectsController extends Controller
{
  public function index()
{
    $user = Auth::user();

    if ($user->role === 'admin') {
        // L'admin voit tout
        $projects = Projects::with('user')->get();
    } else {
        // Le collaborateur voit uniquement les projets où il a au moins une tâche
        $projects = Projects::whereHas('tasks', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with('user') // Pour afficher "By {{ p.user.name }}" dans votre Vue
        ->get();
        dd($projects);
    }

    return Inertia::render('projet/Index', [
        'projects' => $projects
    ]);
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
