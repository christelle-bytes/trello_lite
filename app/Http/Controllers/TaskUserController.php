<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task_user;

class TaskUserController extends Controller
{
 

public function store(Request $request){
    $request->validate([
        'task_id' => 'required|exists:tasks,id',
        'user_id' => 'required|exists:users,id',
    ]);

    Task_user::create([
        'task_id' => $request->task_id,
        'user_id' => $request->user_id,
    ]);

    return back();
}



}
