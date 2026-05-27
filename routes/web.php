<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MantenimientoController;

Route::get('/', function () {
    $totalEquipos = \App\Models\Equipo::count();
    $totalUbicaciones = \App\Models\Ubicacion::count();
    $totalMantenimientos = \App\Models\Mantenimiento::count();
    
    $equiposPorEstado = \App\Models\Equipo::select('estado', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
        ->groupBy('estado')
        ->get()
        ->pluck('total', 'estado')
        ->all();
        
    $estados = ['Disponible', 'En uso', 'En mantenimiento', 'Dado de baja'];
    $statsEstados = [];
    foreach ($estados as $est) {
        $statsEstados[$est] = $equiposPorEstado[$est] ?? 0;
    }

    $recientes = \App\Models\Mantenimiento::with('equipo')
        ->orderBy('fecha_mantenimiento', 'desc')
        ->take(5)
        ->get();

    return view('dashboard', compact('totalEquipos', 'totalUbicaciones', 'totalMantenimientos', 'statsEstados', 'recientes'));
})->name('dashboard');

Route::resource('equipos', EquipoController::class);

Route::resource('ubicaciones',
        UbicacionController::class);

Route::resource('mantenimientos',
        MantenimientoController::class);