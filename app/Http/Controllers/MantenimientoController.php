<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use App\Models\Equipo;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->get();

        return view('mantenimientos.index',
                compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::all();

        return view('mantenimientos.create',
                compact('equipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string|in:Preventivo,Correctivo',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ], [
            'id_equipo.required' => 'El equipo es obligatorio.',
            'id_equipo.exists' => 'El equipo seleccionado no es válido.',
            'tipo_mantenimiento.required' => 'El tipo de mantenimiento es obligatorio.',
            'tipo_mantenimiento.in' => 'El tipo de mantenimiento seleccionado no es válido.',
            'descripcion_falla.required' => 'La descripción de la falla es obligatoria.',
            'acciones_realizadas.required' => 'Las acciones realizadas son obligatorias.',
            'fecha_mantenimiento.required' => 'La fecha de mantenimiento es obligatoria.',
            'fecha_mantenimiento.date' => 'La fecha de mantenimiento debe ser una fecha válida.',
        ]);

        Mantenimiento::create($validated);

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento registrado exitosamente.');
    }

    public function edit($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);

        $equipos = Equipo::all();

        return view('mantenimientos.edit',
                compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, $id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);

        $validated = $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string|in:Preventivo,Correctivo',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ], [
            'id_equipo.required' => 'El equipo es obligatorio.',
            'id_equipo.exists' => 'El equipo seleccionado no es válido.',
            'tipo_mantenimiento.required' => 'El tipo de mantenimiento es obligatorio.',
            'tipo_mantenimiento.in' => 'El tipo de mantenimiento seleccionado no es válido.',
            'descripcion_falla.required' => 'La descripción de la falla es obligatoria.',
            'acciones_realizadas.required' => 'Las acciones realizadas son obligatorias.',
            'fecha_mantenimiento.required' => 'La fecha de mantenimiento es obligatoria.',
            'fecha_mantenimiento.date' => 'La fecha de mantenimiento debe ser una fecha válida.',
        ]);

        $mantenimiento->update($validated);

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->delete();

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento eliminado exitosamente.');
    }
}