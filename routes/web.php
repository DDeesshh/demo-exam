<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('layouts.index');
});

Route::get('/register', [AuthController::class, 'registerShow']);
Route::get('/login', [AuthController::class, 'loginShow']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/application/create', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/application/create', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/review/{id}', [ApplicationController::class, 'review'])->name('applications.review');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::post('/admin/status/{id}', [AdminController::class, 'status'])->name('admin.status');
