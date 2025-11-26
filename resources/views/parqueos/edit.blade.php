@extends('layouts.app')

@section('title', 'Editar Parqueo')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Editar Parqueo - {{ $parqueo->placa }}</h4>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>¡Error en el formulario!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('parqueos.update', $parqueo) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Datos del Vehículo -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-car"></i> Datos del Vehículo
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="placa" class="form-label">
                                        Placa <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('placa') is-invalid @enderror" 
                                           id="placa" 
                                           name="placa" 
                                           value="{{ old('placa', $parqueo->placa) }}"
                                           required>
                                    @error('placa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="color" class="form-label">
                                        Color <span class="text-danger">*</span>
                                    </label>
                                    <input type="color" 
                                           class="form-control form-control-color @error('color') is-invalid @enderror" 
                                           id="color" 
                                           name="color" 
                                           value="{{ old('color', $parqueo->color) }}"
                                           required>
                                    @error('color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="marca" class="form-label">
                                        Marca <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('marca') is-invalid @enderror" 
                                           id="marca" 
                                           name="marca" 
                                           value="{{ old('marca', $parqueo->marca) }}"
                                           required>
                                    @error('marca')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="modelo" class="form-label">
                                        Modelo <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('modelo') is-invalid @enderror" 
                                           id="modelo" 
                                           name="modelo" 
                                           value="{{ old('modelo', $parqueo->modelo) }}"
                                           required>
                                    @error('modelo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Ubicación en el Parqueo -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-location-dot"></i> Ubicación en el Parqueo
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="numero_piso" class="form-label">Número de Piso</label>
                                    <input type="text" 
                                           class="form-control @error('numero_piso') is-invalid @enderror" 
                                           id="numero_piso" 
                                           name="numero_piso" 
                                           value="{{ old('numero_piso', $parqueo->numero_piso) }}">
                                    @error('numero_piso')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="numero_espacio" class="form-label">Número de Espacio</label>
                                    <input type="text" 
                                           class="form-control @error('numero_espacio') is-invalid @enderror" 
                                           id="numero_espacio" 
                                           name="numero_espacio" 
                                           value="{{ old('numero_espacio', $parqueo->numero_espacio) }}">
                                    @error('numero_espacio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Información de Entrada -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-clock"></i> Información de Entrada
                            </h5>

                            <div class="mb-3">
                                <label for="fecha_entrada" class="form-label">
                                    Fecha y Hora de Entrada <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('fecha_entrada') is-invalid @enderror" 
                                       id="fecha_entrada" 
                                       name="fecha_entrada" 
                                       value="{{ old('fecha_entrada', $parqueo->fecha_entrada->format('Y-m-d\TH:i')) }}"
                                       required>
                                @error('fecha_entrada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Información de Salida -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-sign-out-alt"></i> Información de Salida
                            </h5>

                            <div class="mb-3">
                                <label for="fecha_salida" class="form-label">Fecha y Hora de Salida</label>
                                <input type="datetime-local" 
                                       class="form-control @error('fecha_salida') is-invalid @enderror" 
                                       id="fecha_salida" 
                                       name="fecha_salida" 
                                       value="{{ old('fecha_salida', $parqueo->fecha_salida ? $parqueo->fecha_salida->format('Y-m-d\TH:i') : '') }}">
                                @error('fecha_salida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('estado') is-invalid @enderror" 
                                        id="estado" 
                                        name="estado" 
                                        required>
                                    <option value="">-- Selecciona un estado --</option>
                                    <option value="activo" {{ old('estado', $parqueo->estado) === 'activo' ? 'selected' : '' }}>
                                        Activo
                                    </option>
                                    <option value="inactivo" {{ old('estado', $parqueo->estado) === 'inactivo' ? 'selected' : '' }}>
                                        Inactivo
                                    </option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Información del Registro -->
                        <div class="alert alert-info">
                            <strong><i class="fas fa-info-circle"></i> Información:</strong><br>
                            <small>
                                Registrado por: <strong>{{ $parqueo->user->name }}</strong><br>
                                Creado: {{ $parqueo->created_at->format('d/m/Y H:i') }}<br>
                                Última actualización: {{ $parqueo->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex gap-2 justify-content-between">
                            <a href="{{ route('parqueos.dashboard') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
