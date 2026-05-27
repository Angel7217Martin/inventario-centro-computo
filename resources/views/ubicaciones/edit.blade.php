@extends('layouts.app')

@section('title', 'Editar Ubicación')

@section('header_title', 'Editar Ubicación')
@section('header_subtitle', 'Modificar especificaciones y límites del espacio físico')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        
        <form action="{{ route('ubicaciones.update', $ubicacion->id_ubicacion) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid" style="grid-template-columns: 1fr;">
                
                <!-- Nombre del Área -->
                <div class="form-group">
                    <label for="nombre_area" class="form-label">Nombre del Área / Sala</label>
                    <input type="text" 
                           id="nombre_area" 
                           name="nombre_area" 
                           class="form-control @error('nombre_area') is-invalid @enderror" 
                           placeholder="Ej. Sala A, Laboratorio de Redes, Oficina TI" 
                           value="{{ old('nombre_area', $ubicacion->nombre_area) }}">
                    @error('nombre_area')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Capacidad -->
                <div class="form-group">
                    <label for="capacidad" class="form-label">Capacidad Máxima (Número de Equipos)</label>
                    <input type="number" 
                           id="capacidad" 
                           name="capacidad" 
                           class="form-control @error('capacidad') is-invalid @enderror" 
                           placeholder="Ej. 25" 
                           min="1"
                           value="{{ old('capacidad', $ubicacion->capacidad) }}">
                    @error('capacidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Ubicación</button>
            </div>
        </form>
    </div>
@endsection
