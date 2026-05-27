@extends('layouts.app')

@section('title', 'Equipos')

@section('header_title', 'Catálogo de Hardware')
@section('header_subtitle', 'Gestión de computadoras, monitores, impresoras y periféricos')

@section('header_actions')
    <a href="{{ route('equipos.create') }}" class="btn btn-primary">
        <span>➕</span> Nuevo Equipo
    </a>
@endsection

@section('content')
    <div class="card">
        @if(count($equipos) > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Num. Serie</th>
                            <th>Tipo</th>
                            <th>Marca / Modelo</th>
                            <th>Estado</th>
                            <th>Ubicación</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipos as $equipo)
                            <tr>
                                <td style="font-family: monospace; font-weight: 600;">
                                    {{ $equipo->num_serie }}
                                </td>
                                <td>{{ $equipo->tipo_equipo }}</td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-primary);">{{ $equipo->marca }}</div>
                                    <div style="font-size: 0.85rem; color: var(--text-secondary);">{{ $equipo->modelo }}</div>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = 'badge-disponible';
                                        if ($equipo->estado === 'En uso') {
                                            $badgeClass = 'badge-en-uso';
                                        } elseif ($equipo->estado === 'En mantenimiento') {
                                            $badgeClass = 'badge-mantenimiento';
                                        } elseif ($equipo->estado === 'Dado de baja') {
                                            $badgeClass = 'badge-baja';
                                        }
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $equipo->estado }}
                                    </span>
                                </td>
                                <td>
                                    @if($equipo->ubicacion)
                                        <span style="font-weight: 500;">📍 {{ $equipo->ubicacion->nombre_area }}</span>
                                    @else
                                        <span style="color: var(--text-muted); font-style: italic;">Sin asignar</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions-cell" style="justify-content: flex-end;">
                                        <!-- Show Details button -->
                                        <a href="{{ route('equipos.show', $equipo->id_equipo) }}" class="btn-icon btn-icon-view" title="Ver detalles e historial">
                                            👁️
                                        </a>
                                        <!-- Edit button -->
                                        <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn-icon btn-icon-edit" title="Editar">
                                            ✏️
                                        </a>
                                        <!-- Delete form -->
                                        <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este equipo? Esto también eliminará todos sus mantenimientos asociados.');" style="display: inline;">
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
                <p style="font-size: 2.5rem; margin-bottom: 1rem;">💻</p>
                <h3 style="color: var(--text-primary); margin-bottom: 0.5rem;">No hay equipos registrados</h3>
                <p style="margin-bottom: 1.5rem;">Comienza por registrar tu primera computadora, monitor o impresora en el catálogo.</p>
                <a href="{{ route('equipos.create') }}" class="btn btn-primary">Registrar Equipo</a>
            </div>
        @endif
    </div>
@endsection