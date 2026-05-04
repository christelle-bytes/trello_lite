<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Projects;
use Illuminate\Support\Facades\Auth;



class TasksController extends Controller
{
    public function index(){
    $tasks = Tasks::with(['project', 'users'])->latest()->get();
    $users = \App\Models\User::all();
    return Inertia::render("task/Index", ["tasks" => $tasks, "users" => $users]);
}



   public function create(){
    $projects = Projects::all();
    return Inertia::render("task/Create", ["projects" => $projects]);
}

public function store(Request $request){
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'project_id' => 'required|exists:projects,id',
    ]);

    Tasks::create([
        'title' => $request->title,
        'description' => $request->description,
        'status' => 'todo',
        'project_id' => $request->project_id,
    ]);

    return redirect()->route('tasks.index');
}

// Affiche le formulaire de modification avec les données de la tâche et la liste des projets
public function edit(Tasks $task)
{
    $projects = Projects::all();
    return Inertia::render("task/Edit", [
        "task" => $task,
        "projects" => $projects
    ]);
}

public function update(Request $request, Tasks $task)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'project_id' => 'required|exists:projects,id',
        'status' => 'required|in:todo,doing,done',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'project_id' => $request->project_id,
        'status' => $request->status,
    ]);

    return redirect()->route('tasks.index');
}

public function destroy(Tasks $task) 
{
    $task->delete();
    return redirect()->route('tasks.index');
}



public function myTasks(){
    $tasks = Auth::user()->tasks()->with('project')->get();
    return Inertia::render("task/MyTasks", ["tasks" => $tasks]);
}

public function updateStatus(Request $request, Tasks $task){
    $request->validate(['status' => 'required|in:todo,doing,done']);
    $task->update(['status' => $request->status]);
    return back();
}


}
