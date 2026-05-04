<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\TasksController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TaskUserController;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//MON TRAVAIL 

//LA PAGE HOME
Route::get('/home', function(){ return Inertia::render('Home');})->middleware('auth')->name('home');

//LA PAGE DE LISTE DES PROJECTS
Route::get('/project' , [ProjectsController::class , 'index'])->name('project.index');

//LE FORMULAIRE DE PROJECTS
Route::get('project/create' , [ProjectsController::class , 'create'])->middleware('admin');

//LE FORMULAIRE DE PROJECTS
Route::post('project' , [ProjectsController::class , 'store'])->middleware('auth','admin');

//LA PAGE DE LISTE DES TASKS
Route::get('/tasks', [TasksController::class, 'index'])->name('tasks.index');

//PAGE DU FORMULAIRE DE TASKS
Route::get('/tasks/create', [TasksController::class, 'create'])->middleware('admin')->name('tasks.create');

//CREATION D UNE TACHE
Route::post('/tasks', [TasksController::class, 'store'])->middleware('admin')->name('tasks.store');


// AFFICHAGE DU FORMULAIRE D'ÉDITION
Route::get('/tasks/{task}/edit', [TasksController::class, 'edit'])->middleware('admin')->name('tasks.edit');

// MISE À JOUR DES DONNÉES (Titre, Description, Projet)
Route::put('/tasks/{task}', [TasksController::class, 'update'])->middleware('admin')->name('tasks.update');

// SUPPRESSION D'UNE TÂCHE
Route::delete('/tasks/{task}', [TasksController::class, 'destroy'])->middleware('admin')->name('tasks.destroy');


Route::post('/task-user', [TaskUserController::class, 'store'])->middleware('admin')->name('task-user.store');

//POUR DIRIGER VERS LES TACHES INDIVIDUELLES
Route::get('/my-tasks', [TasksController::class, 'myTasks'])->middleware('auth')->name('my-tasks');


//POUR LA MODIFICATION
Route::patch('/tasks/{task}/status', [TasksController::class, 'updateStatus'])->middleware('auth')->name('tasks.status');









require __DIR__.'/auth.php';
