<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Site público ────────────────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/recursos', [SiteController::class, 'features'])->name('features');
Route::get('/frota', [SiteController::class, 'fleet'])->name('fleet');
Route::get('/precos', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Operação (sidebar + topbar, auth-gated mock) ────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/veiculos', [AppController::class, 'vehicles'])->name('app.vehicles');
    Route::get('/app/veiculos/{slug}', [AppController::class, 'vehicle'])->name('app.vehicle');
    Route::get('/app/motoristas', [AppController::class, 'drivers'])->name('app.drivers');
    Route::get('/app/viagens', [AppController::class, 'trips'])->name('app.trips');
    Route::get('/app/manutencao', [AppController::class, 'maintenance'])->name('app.maintenance');
    Route::get('/app/abastecimento', [AppController::class, 'fuel'])->name('app.fuel');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
