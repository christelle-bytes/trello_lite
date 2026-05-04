<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
 protected $fillable = ['title', 'description', 'status' , 'project_id'];
    

public function users(){
    return $this->belongsToMany(User::class, 'task_users', 'task_id', 'user_id');
}


 public function project(){
    return $this->belongsTo(Projects::class, 'project_id');
 }
}
