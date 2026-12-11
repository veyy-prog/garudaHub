<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RatingController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // PROJECT

    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    // Edit proyek
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->name('projects.edit');

    // Update proyek
    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->name('projects.show');

    // RATING
    Route::post('/projects/{project}/rating', [RatingController::class, 'store'])
        ->name('ratings.store');

    // BID / PENAWARAN

    Route::post('/projects/{project}/bids', [BidController::class, 'store'])
        ->name('bids.store');

    Route::post('/projects/{project}/bids/{bid}/winner', [BidController::class, 'selectWinner'])
        ->name('bids.winner');

    // ADMIN

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    // Manajemen pengguna
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])
        ->name('admin.users.updateRole');

    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->name('admin.users.destroy');

    // Manajemen proyek
    Route::delete('/admin/projects/{project}', [AdminController::class, 'destroyProject'])
        ->name('admin.projects.destroy');

});
