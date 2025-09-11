<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\CampoController;
use App\Http\Controllers\LocacionController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('campos', CampoController::class)->except(['show']);
    Route::resource('locaciones', LocacionController::class)->except(['show']);
    Route::resource('areas', AreaController::class)->except(['show']);
});
