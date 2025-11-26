<div class="sidebar sidebar-style-2" data-background-color="dark" style="min-height:100vh;padding-top:20px;">
  <div class="sidebar-logo text-center mb-3">
    <a href="{{ route('home') }}" class="logo">
      <img src="{{ asset('kaiadmin/assets/img/kaiadmin/logo_light.svg') }}" alt="logo" height="28" />
    </a>
  </div>

  <div class="sidebar-wrapper">
    <div class="sidebar-content">
      <ul class="nav nav-secondary flex-column">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="fas fa-home"></i>
            <p>Inicio</p>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('form') ? 'active' : '' }}" href="{{ route('form') }}">
            <i class="fas fa-envelope"></i>
            <p>Formulario</p>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('usuarios') || request()->is('usuarios*') ? 'active' : '' }}" href="{{ route('usuarios') }}">
            <i class="fas fa-users"></i>
            <p>Usuarios</p>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="fas fa-chart-pie"></i>
            <p>Dashboard</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
