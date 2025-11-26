@extends('layouts.kaiadmin')

@section('title','Crear Usuario')

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Crear Usuario</h4>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror" />
          @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Apellido Paterno</label>
          <input type="text" name="paterno" value="{{ old('paterno') }}" class="form-control @error('paterno') is-invalid @enderror" />
          @error('paterno')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary" type="submit">Guardar</button>
        <a href="{{ route('usuarios') }}" class="btn btn-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>

@endsection
