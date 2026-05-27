@extends('layouts.app')

@section('title', 'Editar Mantenimiento')

@section('header_title', 'Editar Mantenimiento')
@section('header_subtitle', 'Modificar los detalles del registro de servicio técnico')

@section('content')
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        
        <form action="{{ route('mantenimientos.update', $mantenimiento->id_mantenimiento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                
                <!-- Equipo -->
                <div class="form-group">
                    <label for="id_equipo" class="form-label">Equipo Relacionado</label>
                    <select id="id_equipo" name="id_equipo" class="form-control @error('id_equipo') is-invalid @enderror">
                        <option value="" disabled>-- Selecciona un equipo --</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id_equipo }}" {{ old('id_equipo', $mantenimiento->id_equipo) == $equipo->id_equipo ? 'selected' : '' }}>
                                {{ $equipo->marca }} {{ $equipo->modelo }} (S/N: {{ $equipo->num_serie }} - {{ $equipo->tipo_equipo }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_equipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tipo de Mantenimiento -->
                <div class="form-group">
                    <label for="tipo_mantenimiento" class="form-label">Tipo de Mantenimiento</label>
                    <select id="tipo_mantenimiento" name="tipo_mantenimiento" class="form-control @error('tipo_mantenimiento') is-invalid @enderror">
                        <option value="" disabled>-- Selecciona el tipo --</option>
                        <option value="Preventivo" {{ old('tipo_mantenimiento', $mantenimiento->tipo_mantenimiento) === 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
                        <option value="Correctivo" {{ old('tipo_mantenimiento', $mantenimiento->tipo_mantenimiento) === 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
                    </select>
                    @error('tipo_mantenimiento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Fecha de Mantenimiento -->
                <div class="form-group form-grid-full">
                    <label for="fecha_mantenimiento" class="form-label">Fecha de Mantenimiento</label>
                    <input type="date" 
                           id="fecha_mantenimiento" 
                           name="fecha_mantenimiento" 
                           class="form-control @error('fecha_mantenimiento') is-invalid @enderror" 
                           value="{{ old('fecha_mantenimiento', $mantenimiento->fecha_mantenimiento) }}">
                    @error('fecha_mantenimiento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Descripción de Falla -->
                <div class="form-group form-grid-full">
                    <label for="descripcion_falla" class="form-label">Descripción de la Falla / Diagnóstico Inicial</label>
                    <textarea id="descripcion_falla" 
                              name="descripcion_falla" 
                              class="form-control @error('descripcion_falla') is-invalid @enderror" 
                              placeholder="Ej. El equipo se reinicia constantemente tras 10 minutos de uso.">{{ old('descripcion_falla', $mantenimiento->descripcion_falla) }}</textarea>
                    @error('descripcion_falla')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Acciones Realizadas -->
                <div class="form-group form-grid-full">
                    <label for="acciones_realizadas" class="form-label">Acciones Realizadas / Solución</label>
                    <textarea id="acciones_realizadas" 
                              name="acciones_realizadas" 
                              class="form-control @error('acciones_realizadas') is-invalid @enderror" 
                              placeholder="Ej. Cambio de pasta térmica y soplado.">{{ old('acciones_realizadas', $mantenimiento->acciones_realizadas) }}</textarea>
                    @error('acciones_realizadas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Registro</button>
            </div>
        </form>
    </div>
@endsection
