<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MyJobApplicationController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\MyJobController;

Route::get('/', [JobController::class, 'index']);
Route::resource('jobs', JobController::class)
 ->only(['index', 'show']);

 Route::get('login', function () {
    return view('auth.create');
})->name('login');

 Route::get('register', function () {
    return to_route('auth.create');
})->name('register');

Route::resource('auth', AuthController::class)
    ->only(['create', 'store']);

// Logout route without model parameter
Route::delete('auth', [AuthController::class, 'destroy'])
    ->name('auth.destroy');

Route::middleware('auth')->group(function () {
    // Job applications nested under jobs, so we know which job is being applied to
    Route::get('jobs/{job}/apply', [JobApplicationController::class, 'create'])
        ->name('job-applications.create');

    Route::post('jobs/{job}/apply', [JobApplicationController::class, 'store'])
        ->name('job-applications.store');
});

Route::middleware('auth')->group(function () {
    Route::resource('my-job-applications', MyJobApplicationController::class)
        ->only(['index', 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::resource('employers', EmployerController::class)
        ->only(['create', 'store']);
});
Route::middleware('auth')->group(function () {
    Route::resource('my-jobs', MyJobController::class)
        ->only(['index']);
});