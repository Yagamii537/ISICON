<nav class="sidebar shadow-sm">
  <div class="brand">
    <img src="{{ asset('img/isicon.png') }}" alt="ISICON">
    <span class="text">ISICON</span>
  </div>

  <div class="sb-section">Principal</div>
  <ul class="sb-list">
    <li class="sb-item">
      <a href="{{ route('admin.dashboard') }}"
         class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span class="text">Dashboard</span>
      </a>
    </li>
    <li class="sb-item">
      <a href="{{ route('campos.index') }}" class="{{ request()->routeIs('campos.*') ? 'active' : '' }}">
        <i class="bi bi-geo"></i><span class="text">Campos</span>
      </a>
    </li>
    <li class="sb-item">
      <a href="{{ route('locaciones.index') }}" class="{{ request()->routeIs('locaciones.*') ? 'active' : '' }}">
        <i class="bi bi-geo-alt"></i><span class="text">Locaciones</span>
      </a>
    </li>
    <li class="sb-item">
      <a href="{{ route('areas.index') }}" class="{{ request()->routeIs('areas.*') ? 'active' : '' }}">
        <i class="bi bi-bounding-box-circles"></i><span class="text">Áreas</span>
      </a>
    </li>

    <li class="sb-item">
    <a href="{{ route('activos.index') }}" class="{{ request()->routeIs('activos.*') ? 'active' : '' }}">
        <i class="bi bi-hdd-network"></i><span class="text">Activos</span>
    </a>
    </li>

    <li class="sb-item">
    <a href="{{ route('componentes.index') }}" class="{{ request()->routeIs('componentes.*') ? 'active' : '' }}">
        <i class="bi bi-cpu"></i><span class="text">Componentes</span>
    </a>
    </li>

    <li class="sb-item">
        <a href="{{ route('ordenes.index') }}" class="{{ request()->routeIs('ordenes.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i><span class="text">Órdenes</span>
        </a>
    </li>



  </ul>

  <div class="sb-section">CUENTA</div>
  <ul class="sb-list">
    <li class="sb-item">
      <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right"></i><span class="text">Salir</span>
      </a>
      <form id="logout-form" class="d-none" method="POST" action="{{ route('logout') }}">@csrf</form>
    </li>
  </ul>
</nav>
