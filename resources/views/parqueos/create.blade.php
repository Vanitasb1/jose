@extends('layouts.app')

@section('title', 'Registrar Nuevo Parqueo')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Registrar Nuevo Parqueo</h4>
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

                    <form action="{{ route('parqueos.store') }}" method="POST">
                        @csrf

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
                                           value="{{ old('placa') }}"
                                           placeholder="Ej: ABC-1234"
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
                                           value="{{ old('color', '#000000') }}"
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
                                           value="{{ old('marca') }}"
                                           placeholder="Ej: Toyota"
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
                                           value="{{ old('modelo') }}"
                                           placeholder="Ej: Corolla"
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
                                           value="{{ old('numero_piso') }}"
                                           placeholder="Ej: 1, 2, 3">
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
                                           value="{{ old('numero_espacio') }}"
                                           placeholder="Ej: A1, B2, C3">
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
                                       value="{{ old('fecha_entrada', now()->format('Y-m-d\TH:i')) }}"
                                       required>
                                @error('fecha_entrada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Por defecto se establecerá la fecha y hora actual
                                </small>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex gap-2 justify-content-between">
                            <a href="{{ route('parqueos.dashboard') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle"></i> Registrar Parqueo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Si el usuario no cambia la fecha, usar la actual
    document.addEventListener('DOMContentLoaded', function() {
        const fechaInput = document.getElementById('fecha_entrada');
        if (!fechaInput.value) {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            fechaInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
        }
    });
</script>
@endsection
