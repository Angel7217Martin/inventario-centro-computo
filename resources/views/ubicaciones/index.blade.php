@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('header_title', 'Áreas del Centro de Cómputo')
@section('header_subtitle', 'Gestión de espacios físicos y capacidad de almacenamiento')

@section('header_actions')
    <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">
        <span>➕</span> Nueva Ubicación
    </a>
@endsection

@section('content')
    <div class="card">
        @if(count($ubicaciones) > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Área</th>
                            <th>Capacidad Máxima</th>
                            <th>Equipos Asignados</th>
                            <th>Ocupación (%)</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ubicaciones as $ubicacion)
                            @php
                                $equiposAsignadosCount = $ubicacion->equipos()->count();
                                $porcentajeOcupacion = $ubicacion->capacidad > 0 ? round(($equiposAsignadosCount / $ubicacion->capacidad) * 100) : 0;
                                
                                $colorClase = 'var(--color-success)';
                                if ($porcentajeOcupacion > 90) {
                                    $colorClase = 'var(--color-danger)';
                                } elseif ($porcentajeOcupacion > 70) {
                                    $colorClase = 'var(--color-warning)';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-primary); font-size: 1rem;">📍 {{ $ubicacion->nombre_area }}</div>
                                </td>
                                <td>
                                    <span style="font-weight: 600;">{{ $ubicacion->capacidad }}</span> dispositivos
                                </td>
                                <td>
                                    <span style="font-weight: 600;">{{ $equiposAsignadosCount }}</span> dispositivos
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <div style="background-color: var(--bg-tertiary); height: 8px; border-radius: 4px; overflow: hidden; flex-grow: 1; max-width: 120px;">
                                            <div style="background-color: {{ $colorClase }}; height: 100%; width: {{ min($porcentajeOcupacion, 100) }}%; border-radius: 4px;"></div>
                                        </div>
                                        <span style="font-weight: 600; font-size: 0.85rem; color: {{ $colorClase }}">{{ $porcentajeOcupacion }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="actions-cell" style="justify-content: flex-end;">
                                        <!-- Edit button -->
                                        <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn-icon btn-icon-edit" title="Editar">
                                            ✏️
                                        </a>
                                        <!-- Delete form -->
                                        <form action="{{ route('ubicaciones.destroy', $ubicacion->id_ubicacion) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta ubicación? Todos los equipos asignados a esta ubicación se eliminarán también en cascada.');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-delete" title="Eliminar">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                <p style="font-size: 2.5rem; margin-bottom: 1rem;">📍</p>
                <h3 style="color: var(--text-primary); margin-bottom: 0.5rem;">No hay ubicaciones registradas</h3>
                <p style="margin-bottom: 1.5rem;">Comienza por registrar un área del centro de cómputo (ej. Laboratorio A, Redes, etc.).</p>
                <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">Registrar Ubicación</a>
            </div>
        @endif
    </div>
@endsection
