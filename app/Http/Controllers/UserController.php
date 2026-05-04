<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'created_at')
            ->latest()
            ->get();

        return Inertia::render('Users/Index', [
            'users' => $users
        ]);
    }
}
