<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TasksController extends Controller
{
    public function index(){
    $tasks = Tasks::with(['project'])->latest()->get();

    return Inertia::render("task/Index", ["tasks"=> $tasks]);
   }
}
