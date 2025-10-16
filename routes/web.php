<?php

use App\Http\Controllers\BloqueController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PiezaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::resource('bloques', BloqueController::class);
    Route::resource('piezas', PiezaController::class);
    
    // API endpoints para carga anidada
    Route::get('api/bloques-by-project/{project}', [ProjectController::class, 'getBloquesByProject'])
        ->name('api.bloques-by-project');
    
    Route::get('api/piezas-by-bloque/{bloque}', [BloqueController::class, 'getPiezasByBloque'])
        ->name('api.piezas-by-bloque');
    
    Route::post('api/piezas/update-peso', [PiezaController::class, 'updatePeso'])
        ->name('api.piezas.update-peso');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
