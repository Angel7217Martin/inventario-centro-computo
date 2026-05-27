@extends('layouts.app')

@section('title', 'Registrar Mantenimiento')

@section('header_title', 'Registrar Mantenimiento')
@section('header_subtitle', 'Agregar una bitácora de servicio preventivo o correctivo a un equipo')

@section('content')
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        
        <form action="{{ route('mantenimientos.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                
                <!-- Equipo -->
                <div class="form-group">
                    <label for="id_equipo" class="form-label">Equipo Relacionado</label>
                    <select id="id_equipo" name="id_equipo" class="form-control @error('id_equipo') is-invalid @enderror">
                        <option value="" disabled selected>-- Selecciona un equipo --</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id_equipo }}" {{ (old('id_equipo') == $equipo->id_equipo || request()->query('id_equipo') == $equipo->id_equipo) ? 'selected' : '' }}>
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
                        <option value="" disabled selected>-- Selecciona el tipo --</option>
                        <option value="Preventivo" {{ old('tipo_mantenimiento') === 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
                        <option value="Correctivo" {{ old('tipo_mantenimiento') === 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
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
                           value="{{ old('fecha_mantenimiento', date('Y-m-d')) }}">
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
                              placeholder="Ej. El equipo se reinicia constantemente tras 10 minutos de uso, o 'Mantenimiento de limpieza trimestral programado'">{{ old('descripcion_falla') }}</textarea>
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
                              placeholder="Ej. Soplado de polvo interno, cambio de pasta térmica, o 'Sustitución de disco duro dañado por un SSD de 480GB e instalación de Windows 11'">{{ old('acciones_realizadas') }}</textarea>
                    @error('acciones_realizadas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <!-- If redirected from equipment page, cancel should go back to it -->
                @if(request()->query('id_equipo'))
                    <a href="{{ route('equipos.show', request()->query('id_equipo')) }}" class="btn btn-secondary">Cancelar</a>
                @else
                    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Cancelar</a>
                @endif
                <button type="submit" class="btn btn-primary">Guardar Registro</button>
            </div>
        </form>
    </div>
@endsection
