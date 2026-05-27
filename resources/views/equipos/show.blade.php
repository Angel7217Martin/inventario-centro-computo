@extends('layouts.app')

@section('title', 'Detalles de Equipo')

@section('header_title', 'Ficha Técnica de Equipo')
@section('header_subtitle', 'Especificaciones detalladas e historial de mantenimientos')

@section('header_actions')
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
        <span>⬅️</span> Volver a la Lista
    </a>
@endsection

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
        
        <!-- Left: Technical Info Card -->
        <div class="card" style="margin-bottom: 0;">
            <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; color: var(--text-primary);">Información del Equipo</h2>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Número de Serie</div>
                    <div style="font-family: monospace; font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-top: 0.15rem;">{{ $equipo->num_serie }}</div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Tipo de Equipo</div>
                    <div style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary); margin-top: 0.15rem;">{{ $equipo->tipo_equipo }}</div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Marca y Modelo</div>
                    <div style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary); margin-top: 0.15rem;">{{ $equipo->marca }} - {{ $equipo->modelo }}</div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Estado Actual</div>
                    <div style="margin-top: 0.25rem;">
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
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Ubicación</div>
                    <div style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary); margin-top: 0.15rem;">
                        @if($equipo->ubicacion)
                            📍 {{ $equipo->ubicacion->nombre_area }}
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">Sin asignar</span>
                        @endif
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600;">Especificaciones de Hardware</div>
                    <div style="font-size: 0.9rem; color: var(--text-secondary); background-color: var(--bg-primary); padding: 0.5rem 0.75rem; border-radius: 6px; margin-top: 0.35rem; white-space: pre-line; border: 1px solid var(--border-color);">{{ $equipo->caracteristicas }}</div>
                </div>

                <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
                    <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-secondary" style="flex: 1; justify-content: center; font-size: 0.85rem;">Editar</a>
                    <a href="{{ route('mantenimientos.create', ['id_equipo' => $equipo->id_equipo]) }}" class="btn btn-primary" style="flex: 1.2; justify-content: center; font-size: 0.85rem;">🔧 Registrar Mto.</a>
                </div>

            </div>
        </div>

        <!-- Right: Maintenance Logs History -->
        <div class="card" style="margin-bottom: 0;">
            <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; color: var(--text-primary);">Historial de Mantenimientos (Bitácora)</h2>
            
            @if(count($equipo->mantenimientos) > 0)
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Falla Reportada</th>
                                <th>Acciones Realizadas</th>
                                <th style="text-align: right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($equipo->mantenimientos as $mant)
                                <tr>
                                    <td style="font-weight: 600; white-space: nowrap;">
                                        {{ \Carbon\Carbon::parse($mant->fecha_mantenimiento)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $mant->tipo_mantenimiento === 'Preventivo' ? 'badge-disponible' : 'badge-mantenimiento' }}">
                                            {{ $mant->tipo_mantenimiento }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($mant->descripcion_falla, 30) }}</td>
                                    <td>{{ Str::limit($mant->acciones_realizadas, 30) }}</td>
                                    <td>
                                        <div class="actions-cell" style="justify-content: flex-end;">
                                            <a href="{{ route('mantenimientos.edit', $mant->id_mantenimiento) }}" class="btn-icon btn-icon-edit" title="Editar">
                                                ✏️
                                            </a>
                                            <form action="{{ route('mantenimientos.destroy', $mant->id_mantenimiento) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este registro de mantenimiento?');" style="display: inline;">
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
                <div style="text-align: center; padding: 3rem 1.5rem; color: var(--text-muted);">
                    <p style="font-size: 2rem; margin-bottom: 0.5rem;">🔧</p>
                    <h3 style="color: var(--text-primary); font-size: 1.1rem; margin-bottom: 0.25rem;">Sin mantenimientos previos</h3>
                    <p style="font-size: 0.9rem;">Este equipo no cuenta con registros preventivos o correctivos de servicio aún.</p>
                </div>
            @endif
        </div>

    </div>
@endsection
