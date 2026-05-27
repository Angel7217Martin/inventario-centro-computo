@extends('layouts.app')

@section('title', 'Dashboard')

@section('header_title', 'Panel de Control')
@section('header_subtitle', 'Resumen general del inventario del centro de cómputo')

@section('content')
    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
        
        <!-- Equipos Card -->
        <div class="card" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0;">
            <div>
                <p style="color: var(--text-secondary); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Equipos</p>
                <h3 style="font-size: 2rem; font-weight: 700; margin-top: 0.25rem; color: var(--text-primary);">{{ $totalEquipos }}</h3>
            </div>
            <div style="font-size: 2rem; background-color: var(--bg-tertiary); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">💻</div>
        </div>

        <!-- Ubicaciones Card -->
        <div class="card" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0;">
            <div>
                <p style="color: var(--text-secondary); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Ubicaciones</p>
                <h3 style="font-size: 2rem; font-weight: 700; margin-top: 0.25rem; color: var(--text-primary);">{{ $totalUbicaciones }}</h3>
            </div>
            <div style="font-size: 2rem; background-color: var(--bg-tertiary); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">📍</div>
        </div>

        <!-- Mantenimientos Card -->
        <div class="card" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0;">
            <div>
                <p style="color: var(--text-secondary); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Mantenimientos</p>
                <h3 style="font-size: 2rem; font-weight: 700; margin-top: 0.25rem; color: var(--text-primary);">{{ $totalMantenimientos }}</h3>
            </div>
            <div style="font-size: 2rem; background-color: var(--bg-tertiary); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">🔧</div>
        </div>

    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        
        <!-- Status Breakdown -->
        <div class="card" style="margin-bottom: 0;">
            <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; color: var(--text-primary);">Estado de los Equipos</h2>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                
                <!-- Disponible -->
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.85rem;">
                        <span style="font-weight: 600; color: var(--color-success);">🟢 Disponible</span>
                        <span style="font-weight: 700; color: var(--text-secondary);">{{ $statsEstados['Disponible'] }}</span>
                    </div>
                    <div style="background-color: var(--bg-tertiary); height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background-color: #22c55e; height: 100%; width: {{ $totalEquipos > 0 ? ($statsEstados['Disponible'] / $totalEquipos) * 100 : 0 }}%;"></div>
                    </div>
                </div>

                <!-- En Uso -->
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.85rem;">
                        <span style="font-weight: 600; color: var(--color-info);">🔵 En uso</span>
                        <span style="font-weight: 700; color: var(--text-secondary);">{{ $statsEstados['En uso'] }}</span>
                    </div>
                    <div style="background-color: var(--bg-tertiary); height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background-color: #3b82f6; height: 100%; width: {{ $totalEquipos > 0 ? ($statsEstados['En uso'] / $totalEquipos) * 100 : 0 }}%;"></div>
                    </div>
                </div>

                <!-- En Mantenimiento -->
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.85rem;">
                        <span style="font-weight: 600; color: var(--color-warning);">🟡 En mantenimiento</span>
                        <span style="font-weight: 700; color: var(--text-secondary);">{{ $statsEstados['En mantenimiento'] }}</span>
                    </div>
                    <div style="background-color: var(--bg-tertiary); height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background-color: #f59e0b; height: 100%; width: {{ $totalEquipos > 0 ? ($statsEstados['En mantenimiento'] / $totalEquipos) * 100 : 0 }}%;"></div>
                    </div>
                </div>

                <!-- Dado de Baja -->
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.85rem;">
                        <span style="font-weight: 600; color: var(--color-danger);">🔴 Dado de baja</span>
                        <span style="font-weight: 700; color: var(--text-secondary);">{{ $statsEstados['Dado de baja'] }}</span>
                    </div>
                    <div style="background-color: var(--bg-tertiary); height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background-color: #ef4444; height: 100%; width: {{ $totalEquipos > 0 ? ($statsEstados['Dado de baja'] / $totalEquipos) * 100 : 0 }}%;"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 0.75rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; color: var(--text-primary);">Accesos Rápidos</h2>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 1.25rem;">Permite agilizar el registro diario de activos y bitácoras.</p>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ route('equipos.create') }}" class="btn btn-primary" style="justify-content: center; width: 100%;">💻 Nuevo Equipo</a>
                <a href="{{ route('ubicaciones.create') }}" class="btn btn-secondary" style="justify-content: center; width: 100%;">📍 Nueva Ubicación</a>
                <a href="{{ route('mantenimientos.create') }}" class="btn btn-secondary" style="justify-content: center; width: 100%;">🔧 Registrar Mantenimiento</a>
            </div>
        </div>

    </div>

    <!-- Recent Maintenances -->
    <div class="card">
        <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-primary);">Últimos Mantenimientos Realizados</h2>
        @if(count($recientes) > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Equipo</th>
                            <th>Tipo</th>
                            <th>Falla Reportada</th>
                            <th>Acciones Realizadas</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recientes as $mant)
                            <tr>
                                <td style="font-weight: 600;">
                                    <a href="{{ route('equipos.show', $mant->equipo->id_equipo) }}" style="color: var(--accent-primary); text-decoration: none;">
                                        {{ $mant->equipo->marca }} {{ $mant->equipo->modelo }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge {{ $mant->tipo_mantenimiento === 'Preventivo' ? 'badge-disponible' : 'badge-mantenimiento' }}">
                                        {{ $mant->tipo_mantenimiento }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($mant->descripcion_falla, 40) }}</td>
                                <td>{{ Str::limit($mant->acciones_realizadas, 40) }}</td>
                                <td style="color: var(--text-secondary); font-size: 0.85rem;">{{ \Carbon\Carbon::parse($mant->fecha_mantenimiento)->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                <p style="font-size: 1.5rem; margin-bottom: 0.5rem;">🔧</p>
                <p>No hay mantenimientos recientes.</p>
            </div>
        @endif
    </div>
@endsection
