<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'create']);
Route::get('/logout', [MainController::class, 'logout'])->name('main_logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/listar', [ProdutoController::class, 'index'])->name('listar');
    Route::get('/create', [ProdutoController::class, 'create'])->name('create');
    Route::post('/store', [ProdutoController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ProdutoController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ProdutoController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [ProdutoController::class, 'destroy'])->name('destroy');
});

Route::get('/nova_pagina_2', [MainController::class, 'nova_pagina_2'])->name('nova_pagina_2');

require __DIR__ . '/auth.php';
