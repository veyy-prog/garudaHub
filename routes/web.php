<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;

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

// Project
Route::middleware('auth')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

	Route::post('/projects/{project}/bids', [BidController::class, 'store'])
    ->name('bids.store');
Route::post('/projects/{project}/bids/{bid}/winner', [BidController::class, 'selectWinner'])
    ->name('bids.winner');

Route::get('/projects/{project}', [ProjectController::class, 	'show'])->name('projects.show');
});
