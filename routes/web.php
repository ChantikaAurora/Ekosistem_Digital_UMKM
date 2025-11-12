<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BackendController;

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');

Route::prefix('admin')->group(function () {
    Route::get('/', [BackendController::class, 'dashboard'])->name('backend.pages.dashboard');
    // Route::get('/users', [BackendController::class, 'users'])->name('admin.users');
});
