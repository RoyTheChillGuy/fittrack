<?php

use App\Livewire\Bmi;

// Auth
use App\Livewire\Profile;
use App\Livewire\Progress;
use App\Livewire\Workouts;

// User Components
use App\Livewire\Dashboard;
use App\Livewire\Schedules;
use App\Livewire\Auth\Login;
use App\Livewire\SearchUser;
use App\Livewire\UserSearch;
use App\Livewire\Auth\Logout;
use App\Livewire\WorkoutTasks;
use App\Livewire\Auth\Register;

// Trainer Components
use App\Livewire\Trainer\AssignTask;
use App\Livewire\Trainer\Monitoring;
use Illuminate\Support\Facades\Route;
use App\Livewire\Trainer\UsersProgress;
use App\Livewire\Trainer\TrainerDashboard;


Route::get('/', function () {
    return view('lp');
})->name('lp');

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::get('/logout', Logout::class)->middleware('auth')->name('logout');
Route::get('/profile', Profile::class)->name('profile');


// ================================
// USER ROUTES
// ================================
Route::middleware(['auth', 'user'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Tugas dari trainer
    Route::get('/tasks', WorkoutTasks::class)->name('user.tasks');

    // Workout menu
    Route::get('/workouts', Workouts::class)->name('workouts');
    Route::get('/schedules', Schedules::class)->name('schedules');

    // Progress
    Route::get('/progress', Progress::class)->name('progress');
    Route::get('/bmi', Bmi::class)->name('bmi');

    
});


// ================================
// TRAINER ROUTES
// ================================
Route::middleware(['auth', 'trainer'])->group(function () {

    Route::get('/trainer/progress', UsersProgress::class)->name('trainer.progress');

    Route::get('/trainer/assign', AssignTask::class)->name('trainer.assign');

    Route::get('/trainer/monitor', Monitoring::class)->name('trainer.monitor');

});
