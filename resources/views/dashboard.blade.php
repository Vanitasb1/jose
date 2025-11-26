@extends('layouts.kaiadmin')

@section('title','Dashboard')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Usuarios</h5>
          <p class="card-text">Total usuarios: <strong>—</strong></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Formularios recibidos</h5>
          <p class="card-text">Envíos recientes: <strong>—</strong></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Estado</h5>
          <p class="card-text">Sistema operativo: <strong>{{ PHP_OS }}</strong></p>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
