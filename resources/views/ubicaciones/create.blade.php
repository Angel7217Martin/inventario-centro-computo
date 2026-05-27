@extends('layouts.app')

@section('title', 'Agregar Ubicación')

@section('header_title', 'Registrar Nueva Ubicación')
@section('header_subtitle', 'Definir una nueva área física dentro del centro de cómputo')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        
        <form action="{{ route('ubicaciones.store') }}" method="POST">
            @csrf

            <div class="form-grid" style="grid-template-columns: 1fr;">
                
                <!-- Nombre del Área -->
                <div class="form-group">
                    <label for="nombre_area" class="form-label">Nombre del Área / Sala</label>
                    <input type="text" 
                           id="nombre_area" 
                           name="nombre_area" 
                           class="form-control @error('nombre_area') is-invalid @enderror" 
                           placeholder="Ej. Sala A, Laboratorio de Redes, Oficina TI" 
                           value="{{ old('nombre_area') }}">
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
                           value="{{ old('capacidad') }}">
                    @error('capacidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Registrar Ubicación</button>
            </div>
        </form>
    </div>
@endsection
