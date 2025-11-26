@extends('layouts.app')

@section('title', 'Dashboard de Parqueos')

@section('content')
<div class="container mt-4">
    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Parqueos</h6>
                            <h2 class="mb-0">{{ $estadisticas['total'] }}</h2>
                        </div>
                        <i class="fas fa-car fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Activos</h6>
                            <h2 class="mb-0">{{ $estadisticas['activos'] }}</h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white shadow-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Inactivos</h6>
                            <h2 class="mb-0">{{ $estadisticas['inactivos'] }}</h2>
                        </div>
                        <i class="fas fa-times-circle fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón crear nuevo parqueo -->
    <div class="mb-4">
        <a href="{{ route('parqueos.create') }}" class="btn btn-success btn-lg">
            <i class="fas fa-plus-circle"></i> Registrar Nuevo Parqueo
        </a>
    </div>

    <!-- Tabla de parqueos -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-list"></i> Parqueos Registrados</h5>
        </div>
        <div class="card-body">
            @if($parqueos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Placa</th>
                                <th>Marca/Modelo</th>
                                <th>Color</th>
                                <th>Ubicación</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Estado</th>
                                @auth
                                    @if(Auth::user()->isAdmin())
                                        <th>Registrado por</th>
                                    @endif
                                @endauth
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parqueos as $parqueo)
                                <tr>
                                    <td><strong>{{ $parqueo->placa }}</strong></td>
                                    <td>{{ $parqueo->marca }} {{ $parqueo->modelo }}</td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $parqueo->color }}; color: #fff;">
                                            {{ $parqueo->color }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($parqueo->numero_piso && $parqueo->numero_espacio)
                                            Piso {{ $parqueo->numero_piso }} - Espacio {{ $parqueo->numero_espacio }}
                                        @else
                                            <em class="text-muted">No especificada</em>
                                        @endif
                                    </td>
                                    <td>{{ $parqueo->fecha_entrada->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($parqueo->fecha_salida)
                                            {{ $parqueo->fecha_salida->format('d/m/Y H:i') }}
                                        @else
                                            <em class="text-muted">-</em>
                                        @endif
                                    </td>
                                    <td>
                                        @if($parqueo->estado === 'activo')
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    @auth
                                        @if(Auth::user()->isAdmin())
                                            <td>{{ $parqueo->user->name }}</td>
                                        @endif
                                    @endauth
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('parqueos.edit', $parqueo) }}" class="btn btn-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($parqueo->estado === 'activo')
                                                <form action="{{ route('parqueos.salida', $parqueo) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-info" title="Registrar Salida" onclick="return confirm('¿Registrar salida para este vehículo?')">
                                                        <i class="fas fa-sign-out-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @auth
                                                @if(Auth::user()->isAdmin())
                                                    <form action="{{ route('parqueos.destroy', $parqueo) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de que desea eliminar este parqueo?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $parqueos->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i>
                    <p class="mb-0">No hay parqueos registrados. <a href="{{ route('parqueos.create') }}">Registra uno ahora</a></p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
