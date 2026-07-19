<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Rota Pública (Site)
Route::get('/', [SiteController::class, 'index'])->name('site.index'); // [cite: 83]

// Rotas de Autenticação (Deslogado)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/login/code', [AuthController::class, 'showCodeForm'])->name('login.code');
    Route::post('/login/code', [AuthController::class, 'verifyCode']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Grupo do Painel Admin (Protegido)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Rotas do Perfil
    Route::get('/perfil', [\App\Http\Controllers\ProfileController::class, 'index'])->name('admin.profile');
    Route::post('/perfil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('admin.profile.update');
    
    // Futuras rotas de Usuários...
});

Route::middleware('admin')->prefix('usuarios')->group(function () {
    Route::get('/', [\App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index');
        
    Route::get('/novo', [\App\Http\Controllers\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/', [\App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store');
    
    Route::get('/{user}/editar', [\App\Http\Controllers\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy');
});