@extends('layouts.kaiadmin')

@section('title', 'Formulario')

@section('content')
<div class="card">
  <div class="card-body">
    <h3 class="card-title">Formulario de contacto</h3>

    @if(session('data'))
      <div class="mb-3">
        <strong>Datos enviados:</strong>
        <pre>{{ print_r(session('data'), true) }}</pre>
      </div>
    @endif

    <form method="POST" action="{{ route('form.submit') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input class="form-control" type="text" name="name" value="{{ old('name') }}" />
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" value="{{ old('email') }}" />
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Mensaje</label>
        <textarea class="form-control" name="message">{{ old('message') }}</textarea>
        @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>

      <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
  </div>
</div>

@endsection
