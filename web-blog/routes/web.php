<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/masuk', [AuthenticationController::class, 'masuk']);
Route::post('/create', [AuthenticationController::class, 'create'])->name('login');
Route::get('/logout', [AuthenticationController::class, 'keluar'])->name('logout');
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/detail-blog/{id}', [BlogController::class, 'show']);
Route::get('/create-blog', [BlogController::class, 'add'])->name('post');
Route::post('/create-blog', [BlogController::class, 'store'])->name('store');
Route::get('/edit-blog/{id}', [BlogController::class, 'edit']);
Route::post('/update-blog/{id}', [BlogController::class, 'update'])->name('update')->middleware('post-owner');
Route::get('/delete-blog/{id}', [BlogController::class, 'destroy'])->middleware('post-owner');
