<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ProfileController;
use App\Models\Anggota;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Master User list - show anggota table
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/create-users', [UserController::class, 'create'])->name('user.create');
    Route::post('/store-users', [UserController::class, 'store'])->name('user.store');
    Route::get('/edit-users/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/update-users/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/destroy-users/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

require __DIR__ . '/auth.php';
