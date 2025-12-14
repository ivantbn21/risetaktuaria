<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // File Routes
    Route::prefix('api')->group(function () {
    Route::get('/files', [FileController::class, 'index']);
    Route::post('/files', [FileController::class, 'store']);
    Route::get('/files/{id}', [FileController::class, 'show']);
    Route::put('/files/{id}', [FileController::class, 'update']);
    Route::post('/files/{id}/star', [FileController::class, 'toggleStar']);
    Route::post('/files/{id}/trash', [FileController::class, 'trash']);
    Route::post('/files/{id}/restore', [FileController::class, 'restore']);
    Route::delete('/files/{id}', [FileController::class, 'destroy']);
    Route::post('/files/bulk-delete', [FileController::class, 'bulkDelete']);

    // Folder Routes
    Route::get('/folders', [FolderController::class, 'index']);
    Route::post('/folders', [FolderController::class, 'store']);
    Route::get('/folders/{id}', [FolderController::class, 'show']);
    Route::put('/folders/{id}', [FolderController::class, 'update']);
    Route::delete('/folders/{id}', [FolderController::class, 'destroy']);
    Route::get('/folders/{id}/download', [FolderController::class, 'download']);

    // Event Routes
    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::get('/events/{id}', [EventController::class, 'show']);
    Route::put('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);

    // Export Routes
    Route::get('/export/files/pdf', [\App\Http\Controllers\ExportController::class, 'exportFilesPdf']);
    Route::get('/export/files/excel', [\App\Http\Controllers\ExportController::class, 'exportFilesExcel']);
    Route::get('/export/events/pdf', [\App\Http\Controllers\ExportController::class, 'exportEventsPdf']);
    Route::get('/export/events/excel', [\App\Http\Controllers\ExportController::class, 'exportEventsExcel']);
    });
});
