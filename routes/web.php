<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerabotController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

$sqlitePath = config('database.connections.sqlite.database');
if (config('database.default') === 'sqlite' && $sqlitePath && $sqlitePath !== ':memory:') {
    if (!File::exists($sqlitePath)) {
        File::ensureDirectoryExists(dirname($sqlitePath));
        File::put($sqlitePath, '');
        Artisan::call('migrate', ['--force' => true, '--seed' => true]);
    }
}

// Route aplikasi kamu di bawah ini...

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