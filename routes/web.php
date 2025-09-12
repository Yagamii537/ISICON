<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\CampoController;
use App\Http\Controllers\ActivoController;
use App\Http\Controllers\LocacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComponenteController;
use App\Http\Controllers\OrdenTrabajoController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');               // Ruta del login (Jetstream/Breeze)
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('campos', CampoController::class)->except(['show']);
    Route::resource('locaciones', LocacionController::class)->except(['show']);
    Route::resource('areas', AreaController::class)->except(['show']);
    Route::resource('activos', ActivoController::class)->except(['show']);
    Route::resource('componentes', ComponenteController::class)->except(['show']);
    Route::resource('ordenes', OrdenTrabajoController::class);

    Route::get('/ajax/activos-por-area/{area}', [OrdenTrabajoController::class, 'activosPorArea'])
        ->name('ajax.activos.area');
});
