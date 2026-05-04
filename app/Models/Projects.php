<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{

    protected $fillable = ['nom', 'user_id'];
    public function tasks(){
        return $this->hasMany(Tasks::class, 'project_id');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
