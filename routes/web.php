<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerabotController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PerabotController::class, 'publicIndex'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('admin/perabots/pdf', [PerabotController::class, 'exportPdf'])->name('admin.perabots.pdf');

    Route::resource('admin/perabots', PerabotController::class)
        ->names('admin.perabots')
        ->except(['show']);
});