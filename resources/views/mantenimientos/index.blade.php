@extends('layouts.app')

@section('title', 'Mantenimientos')

@section('header_title', 'Bitácora de Mantenimientos')
@section('header_subtitle', 'Historial y planificación de servicios preventivos y correctivos')

@section('header_actions')
    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary">
        <span>➕</span> Registrar Mantenimiento
    </a>
@endsection

@section('content')
    <div class="card">
        @if(count($mantenimientos) > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Equipo</th>
                            <th>Ubicación</th>
                            <th>Tipo Mto.</th>
                            <th>Fecha</th>
                            <th>Descripción de Falla</th>
                            <th>Acciones Realizadas</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mantenimientos as $mantenimiento)
                            <tr>
                                <td>
                                    @if($mantenimiento->equipo)
                                        <a href="{{ route('equipos.show', $mantenimiento->equipo->id_equipo) }}" style="color: var(--accent-secondary); text-decoration: none; font-weight: 600;">
                                            {{ $mantenimiento->equipo->marca }} {{ $mantenimiento->equipo->modelo }}
                                        </a>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary); font-family: monospace;">S/N: {{ $mantenimiento->equipo->num_serie }}</div>
                                    @else
                                        <span style="color: var(--text-muted); font-style: italic;">Equipo eliminado</span>
                                    @endif
                                </td>
                                <td>
                                    @if($mantenimiento->equipo && $mantenimiento->equipo->ubicacion)
                                        <span style="font-size: 0.9rem;">📍 {{ $mantenimiento->equipo->ubicacion->nombre_area }}</span>
                                    @else
                                        <span style="color: var(--text-muted); font-style: italic;">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $mantenimiento->tipo_mantenimiento === 'Preventivo' ? 'badge-disponible' : 'badge-mantenimiento' }}">
                                        {{ $mantenimiento->tipo_mantenimiento }}
                                    </span>
                                </td>
                                <td style="font-weight: 500;">
                                    {{ \Carbon\Carbon::parse($mantenimiento->fecha_mantenimiento)->format('d/m/Y') }}
                                </td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $mantenimiento->descripcion_falla }}">
                                    {{ $mantenimiento->descripcion_falla }}
                                </td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $mantenimiento->acciones_realizadas }}">
                                    {{ $mantenimiento->acciones_realizadas }}
                                </td>
                                <td>
                                    <div class="actions-cell" style="justify-content: flex-end;">
                                        <!-- Edit button -->
                                        <a href="{{ route('mantenimientos.edit', $mantenimiento->id_mantenimiento) }}" class="btn-icon btn-icon-edit" title="Editar">
                                            ✏️
                                        </a>
                                        <!-- Delete form -->
                                        <form action="{{ route('mantenimientos.destroy', $mantenimiento->id_mantenimiento) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este registro de mantenimiento?');" style="display: inline;">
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
                <p style="font-size: 2.5rem; margin-bottom: 1rem;">🔧</p>
                <h3 style="color: var(--text-primary); margin-bottom: 0.5rem;">No hay mantenimientos registrados</h3>
                <p style="margin-bottom: 1.5rem;">Comienza por registrar una acción preventiva o correctiva para algún equipo de cómputo.</p>
                <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary">Registrar Mantenimiento</a>
            </div>
        @endif
    </div>
@endsection
