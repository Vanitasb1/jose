<nav style="background:#2d3748;color:#fff;padding:12px;display:flex;gap:12px;">
  <a style="color:#fff;text-decoration:none;font-weight:bold;" href="{{ route('home') }}">Inicio</a>
  <a style="color:#fff;text-decoration:none;" href="{{ route('usuarios') }}">Usuarios</a>
  <a style="color:#fff;text-decoration:none;" href="{{ route('form') }}">Formulario</a>
</nav>
<nav style="background:#222;color:#fff;padding:10px;">
  <div class="nav-brand">Mi App - Navbar</div>
  <div style="margin-top:8px;">
    <a href="{{ route('usuarios') }}" style="color:#fff;margin-right:8px;">Usuarios</a>
    <a href="{{ url('/') }}" style="color:#fff;">Inicio</a>
  </div>
</nav>
