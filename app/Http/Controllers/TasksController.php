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
        'project_id' => 'required|exists:projects,id',
    ]);

    Tasks::create([
        'title' => $request->title,
        'status' => 'todo',
        'project_id' => $request->project_id,
    ]);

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
