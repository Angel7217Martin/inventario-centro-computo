<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubicacion;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicaciones = Ubicacion::all();

        return view('ubicaciones.index',
                compact('ubicaciones'));
    }

    public function create()
    {
        return view('ubicaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_area' => 'required|string|max:255|unique:ubicaciones,nombre_area',
            'capacidad' => 'required|integer|min:1',
        ], [
            'nombre_area.required' => 'El nombre del área es obligatorio.',
            'nombre_area.unique' => 'Este nombre de área ya está registrado.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad debe ser de al menos 1.',
        ]);

        Ubicacion::create($validated);

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación registrada exitosamente.');
    }

    public function edit($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        return view('ubicaciones.edit',
                compact('ubicacion'));
    }

    public function update(Request $request, $id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        $validated = $request->validate([
            'nombre_area' => 'required|string|max:255|unique:ubicaciones,nombre_area,' . $id . ',id_ubicacion',
            'capacidad' => 'required|integer|min:1',
        ], [
            'nombre_area.required' => 'El nombre del área es obligatorio.',
            'nombre_area.unique' => 'Este nombre de área ya está registrado por otra ubicación.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad debe ser de al menos 1.',
        ]);

        $ubicacion->update($validated);

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->delete();

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación eliminada exitosamente.');
    }
}