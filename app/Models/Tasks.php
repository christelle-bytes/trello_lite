<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
 protected $fillable = ['title', 'description', 'status' , 'project_id'];
    

 public function user(){
    return $this->hasMany(User::class);
 }

 public function project(){
    return $this->belongsTo(Projects::class);
 }
}
