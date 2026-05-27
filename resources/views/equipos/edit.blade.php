@extends('layouts.app')

@section('title', 'Editar Equipo')

@section('header_title', 'Editar Equipo')
@section('header_subtitle', 'Modificar la información técnica y de ubicación del dispositivo')

@section('content')
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        
        <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                
                <!-- Tipo de Equipo -->
                <div class="form-group">
                    <label for="tipo_equipo" class="form-label">Tipo de Equipo</label>
                    <input type="text" 
                           id="tipo_equipo" 
                           name="tipo_equipo" 
                           class="form-control @error('tipo_equipo') is-invalid @enderror" 
                           placeholder="Ej. CPU, Laptop, Monitor, Impresora" 
                           value="{{ old('tipo_equipo', $equipo->tipo_equipo) }}">
                    @error('tipo_equipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Número de Serie -->
                <div class="form-group">
                    <label for="num_serie" class="form-label">Número de Serie (Único)</label>
                    <input type="text" 
                           id="num_serie" 
                           name="num_serie" 
                           class="form-control @error('num_serie') is-invalid @enderror" 
                           placeholder="Ej. MXL2354P9D" 
                           value="{{ old('num_serie', $equipo->num_serie) }}">
                    @error('num_serie')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Marca -->
                <div class="form-group">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" 
                           id="marca" 
                           name="marca" 
                           class="form-control @error('marca') is-invalid @enderror" 
                           placeholder="Ej. HP, Dell, Lenovo" 
                           value="{{ old('marca', $equipo->marca) }}">
                    @error('marca')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Modelo -->
                <div class="form-group">
                    <label for="modelo" class="form-label">Modelo</label>
                    <input type="text" 
                           id="modelo" 
                           name="modelo" 
                           class="form-control @error('modelo') is-invalid @enderror" 
                           placeholder="Ej. ProDesk 600 G3, Latitude 5420" 
                           value="{{ old('modelo', $equipo->modelo) }}">
                    @error('modelo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Estado -->
                <div class="form-group">
                    <label for="estado" class="form-label">Estado del Equipo</label>
                    <select id="estado" name="estado" class="form-control @error('estado') is-invalid @enderror">
                        <option value="" disabled>-- Selecciona un estado --</option>
                        <option value="Disponible" {{ old('estado', $equipo->estado) === 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="En uso" {{ old('estado', $equipo->estado) === 'En uso' ? 'selected' : '' }}>En uso</option>
                        <option value="En mantenimiento" {{ old('estado', $equipo->estado) === 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                        <option value="Dado de baja" {{ old('estado', $equipo->estado) === 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Ubicación -->
                <div class="form-group">
                    <label for="ubicacion_id" class="form-label">Ubicación asignada</label>
                    <select id="ubicacion_id" name="ubicacion_id" class="form-control @error('ubicacion_id') is-invalid @enderror">
                        <option value="" disabled>-- Selecciona una ubicación --</option>
                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id_ubicacion }}" {{ old('ubicacion_id', $equipo->ubicacion_id) == $ubicacion->id_ubicacion ? 'selected' : '' }}>
                                {{ $ubicacion->nombre_area }} (Capacidad: {{ $ubicacion->capacidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('ubicacion_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Características -->
                <div class="form-group form-grid-full">
                    <label for="caracteristicas" class="form-label">Características de Hardware</label>
                    <textarea id="caracteristicas" 
                              name="caracteristicas" 
                              class="form-control @error('caracteristicas') is-invalid @enderror" 
                              placeholder="Ej. RAM: 16GB DDR4, Procesador: Intel Core i5-10500, Disco Duro: 512GB SSD">{{ old('caracteristicas', $equipo->caracteristicas) }}</textarea>
                    @error('caracteristicas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Equipo</button>
            </div>
        </form>
    </div>
@endsection