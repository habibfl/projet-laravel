<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return view('welcome');
    }
    return redirect()->route('login');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/nouveau', function () {
        return view('nouveau');
    })->name('nouveau');
    
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::get('/competences/create', [CompetenceController::class, 'create'])->name('competences.create');
});

Route::middleware('auth')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::get('/competences', [CompetenceController::class, 'index'])->name('competences.index');
    Route::get('/competences/{competence}', [CompetenceController::class, 'show'])->name('competences.show');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    
    Route::post('/competences', [CompetenceController::class, 'store'])->name('competences.store');
    Route::get('/competences/{competence}/edit', [CompetenceController::class, 'edit'])->name('competences.edit');
    Route::put('/competences/{competence}', [CompetenceController::class, 'update'])->name('competences.update');
    Route::delete('/competences/{competence}', [CompetenceController::class, 'destroy'])->name('competences.destroy');
});

require __DIR__.'/auth.php';