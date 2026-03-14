<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PageUserController;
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

    //Permissions Routes
    Route::prefix('permissions')->name('permissions.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::post('/store', [PermissionController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PermissionController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PermissionController::class, 'destroy'])->name('destroy');
    });

    //Roles Routes
    Route::prefix('roles')->name('roles.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::post('/store', [RoleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [RoleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [RoleController::class, 'destroy'])->name('destroy');
    });

    //pageusers Routes
    Route::prefix('pageusers')->name('pageusers.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', [PageUserController::class, 'index'])->name('index');
        Route::post('/store', [PageUserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PageUserController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [PageUserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PageUserController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';
