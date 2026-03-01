<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;

// Public routes (no token needed)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (token required)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::prefix('project')->middleware('auth:sanctum')->group(function () {
    Route::post('/create', [ProjectController::class, 'store'])->name('project.create');
    Route::get('/list', [ProjectController::class, 'index'])->name('project.list');
    Route::get('/{project}', [ProjectController::class, 'show'])->name('project.show');
    Route::put('/{project}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');
});
});