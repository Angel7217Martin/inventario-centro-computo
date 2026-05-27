<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Ubicacion;



class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $equipos = Equipo::with('ubicacion')->get();

        return view('equipos.index', compact('equipos'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ubicaciones = Ubicacion::all();

        return view('equipos.create', compact('ubicaciones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|unique:equipos,num_serie|max:255',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string|in:Disponible,En uso,En mantenimiento,Dado de baja',
            'ubicacion_id' => 'required|exists:ubicaciones,id_ubicacion',
        ], [
            'tipo_equipo.required' => 'El tipo de equipo es obligatorio.',
            'num_serie.required' => 'El número de serie es obligatorio.',
            'num_serie.unique' => 'Este número de serie ya está registrado.',
            'marca.required' => 'La marca es obligatoria.',
            'modelo.required' => 'El modelo es obligatorio.',
            'caracteristicas.required' => 'Las características son obligatorias.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'ubicacion_id.required' => 'La ubicación es obligatoria.',
            'ubicacion_id.exists' => 'La ubicación seleccionada no es válida.',
        ]);

        Equipo::create($validated);

        return redirect()->route('equipos.index')->with('success', 'Equipo registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $equipo = Equipo::with('ubicacion', 'mantenimientos')
                    ->findOrFail($id);

        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);

        $ubicaciones = Ubicacion::all();

        return view('equipos.edit',
                compact('equipo', 'ubicaciones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $equipo = Equipo::findOrFail($id);

        $validated = $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|max:255|unique:equipos,num_serie,' . $id . ',id_equipo',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string|in:Disponible,En uso,En mantenimiento,Dado de baja',
            'ubicacion_id' => 'required|exists:ubicaciones,id_ubicacion',
        ], [
            'tipo_equipo.required' => 'El tipo de equipo es obligatorio.',
            'num_serie.required' => 'El número de serie es obligatorio.',
            'num_serie.unique' => 'Este número de serie ya está registrado por otro equipo.',
            'marca.required' => 'La marca es obligatoria.',
            'modelo.required' => 'El modelo es obligatorio.',
            'caracteristicas.required' => 'Las características son obligatorias.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'ubicacion_id.required' => 'La ubicación es obligatoria.',
            'ubicacion_id.exists' => 'La ubicación seleccionada no es válida.',
        ]);

        $equipo->update($validated);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado exitosamente.');
    }
}
