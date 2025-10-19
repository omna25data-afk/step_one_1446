<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotaryController;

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

Route::get('/', [NotaryController::class, 'home'])->name('home');
Route::get('/home', [NotaryController::class, 'home'])->name('home');
Route::get('/notaries', [NotaryController::class, 'index'])->name('notaries.index');
Route::get('/notaries/search', [NotaryController::class, 'search'])->name('notaries.search');
Route::get('/notaries/{id}', [NotaryController::class, 'show'])->name('notaries.show');
