<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectModelController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [UserController::class, 'index'])->middleware(['auth'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('users', UserController::class);
    Route::resource('subjects', SubjectModelController::class);

    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::get('users/deleteds', [UserController::class, 'deleteds'])->name('users.deleteds');

    Route::get('/admin/usuarios', [AdminController::class, 'index'])
    ->middleware(['auth', 'admin']) 
    ->name('admin.users.index');

    Route::post('/enroll', [UserController::class, 'enroll'])->name('users.enroll');
});

Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

require __DIR__.'/auth.php';
