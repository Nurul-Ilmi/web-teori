<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::delete('/data/{id}', function ($id) {
        if (!\Illuminate\Support\Facades\Gate::allows('delete-data')) {
            abort(403);
        }
        return back()->with('success', 'Data berhasil dihapus');
    })->name('data.delete')->middleware('admin');
});