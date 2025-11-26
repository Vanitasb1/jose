@extends('layouts.kaiadmin')

@section('title','Usuarios')

@section('content')
<div class="container-fluid">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="card-title mb-0">Listado de usuarios</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUsuarioModal">Nuevo usuario</button>
      </div>
      <table class="table table-striped mt-3">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Creado</th>
          </tr>
        </thead>
        <tbody>
          @forelse($usuarios as $u)
            <tr>
              <td>{{ $u->id }}</td>
              <td>{{ $u->nombre }}</td>
              <td>{{ $u->paterno }}</td>
              <td>{{ optional($u->created_at)->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4">No hay usuarios aún.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>


<!-- Create Usuario Modal -->
<div class="modal fade" id="createUsuarioModal" tabindex="-1" aria-labelledby="createUsuarioModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createUsuarioModalLabel">Crear Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createUsuarioForm" method="POST" action="{{ route('usuarios.store') }}">
        @csrf
        <div class="modal-body">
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
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // If there are validation errors submitted from the modal, open it automatically
      @if ($errors->has('nombre') || $errors->has('paterno'))
        var myModal = new bootstrap.Modal(document.getElementById('createUsuarioModal'));
        myModal.show();
      @endif

      // AJAX submit for the modal form
      const form = document.getElementById('createUsuarioForm');
      if (form) {
        form.addEventListener('submit', async function (e) {
          e.preventDefault();
          clearErrors();
          const url = form.action;
          const fd = new FormData(form);

          try {
            const res = await fetch(url, {
              method: 'POST',
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
              },
              body: fd
            });

            if (res.status === 201) {
              const data = await res.json();
              prependUsuarioRow(data);
              // close modal
              const modalEl = document.getElementById('createUsuarioModal');
              const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
              modal.hide();
              // show success alert
              showAlert('Usuario creado correctamente');
              form.reset();
            } else if (res.status === 422) {
              const err = await res.json();
              showValidationErrors(err.errors || {});
            } else {
              const txt = await res.text();
              console.error('Unexpected response', res.status, txt);
            }
          } catch (err) {
            console.error(err);
          }
        });
      }

      function clearErrors(){
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
      }

      function showValidationErrors(errors){
        Object.keys(errors).forEach(name => {
          const field = form.querySelector('[name="'+name+'"]');
          if (field) {
            field.classList.add('is-invalid');
            const div = document.createElement('div');
            div.className = 'invalid-feedback';
            div.innerText = errors[name].join('\n');
            field.parentNode.appendChild(div);
          }
        });
      }

      function prependUsuarioRow(u){
        const tbody = document.querySelector('table tbody');
        if (!tbody) return;
        const tr = document.createElement('tr');
        const created = u.created_at ? u.created_at.split('T')[0] : '';
        tr.innerHTML = `<td>${u.id}</td><td>${escapeHtml(u.nombre)}</td><td>${escapeHtml(u.paterno)}</td><td>${created}</td>`;
        tbody.prepend(tr);
      }

      function showAlert(msg){
        const container = document.querySelector('.container-fluid');
        if (!container) return;
        const alert = document.createElement('div');
        alert.className = 'alert alert-success';
        alert.innerText = msg;
        container.prepend(alert);
        setTimeout(()=>alert.remove(), 4000);
      }

      function escapeHtml(str){
        if(!str) return '';
        return String(str).replace(/[&<>"']/g, function(s){
          return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[s];
        });
      }
    });
  </script>
@endsection

@endsection
