<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard · PetroIR')</title>

  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" href="{{ asset('img/isicon.png') }}">

  @livewireStyles
  <style>
    :root{
      /* Marca */
      --isicon-blue:#0a5db1;
      --isicon-red:#e0172c;
      --isicon-blue-soft:rgba(10,93,177,.08);
      /* Sidebar */
      --sidebar-bg:#0b1220;
      --sidebar-fg:#e5e7eb;
      --sidebar-muted:#9aa3b2;
      --sidebar-w-expanded:260px;
      --sidebar-w-collapsed:78px;
    }

    /* Estado sidebar (persistente) */
    body.sidebar-collapsed{ --sidebar-w: var(--sidebar-w-collapsed); }
    body:not(.sidebar-collapsed){ --sidebar-w: var(--sidebar-w-expanded); }

    .brand-topbar{ border-bottom:3px solid var(--isicon-red); }

    /* Shell 2 columnas SIN espacios. 2ª columna se estira 100% */
    .app-shell{
      display:grid;
      grid-template-columns: var(--sidebar-w) minmax(0,1fr);
      gap:0;
      min-height: calc(100dvh - 56px); /* resta navbar */
    }

    /* Sidebar */
    .sidebar{
      position:sticky; top:0; height:calc(100dvh - 56px);
      width:var(--sidebar-w);
      background:var(--sidebar-bg); color:var(--sidebar-fg);
      overflow:hidden; border-right:1px solid rgba(255,255,255,.06);
      transition:width .25s ease; z-index:10;
    }
    .sidebar .brand{ display:flex; align-items:center; gap:.75rem; padding:1rem .9rem; border-bottom:1px solid rgba(255,255,255,.06); }
    .sidebar .brand img{ width:34px; height:34px; object-fit:contain; }
    .sidebar .brand .text{ white-space:nowrap; font-weight:600; transition:opacity .2s; }
    body.sidebar-collapsed .sidebar .brand .text,
    body.sidebar-collapsed .sidebar .sb-section,
    body.sidebar-collapsed .sidebar .sb-item a .text{ opacity:0; }

    .sb-section{ padding:.75rem .9rem .25rem; font-size:.72rem; text-transform:uppercase; color:var(--sidebar-muted); }
    .sb-list{ list-style:none; margin:0; padding:.35rem .5rem; }
    .sb-item a{
      display:flex; align-items:center; gap:.8rem;
      padding:.55rem .6rem; margin:.15rem 0; border-radius:.6rem;
      color:var(--sidebar-fg); text-decoration:none; white-space:nowrap;
    }
    .sb-item a .bi{ font-size:1.15rem; width:1.6rem; text-align:center; }
    .sb-item a:hover, .sb-item a.active{
      background:var(--isicon-blue-soft); color:#fff; outline:1px solid rgba(10,93,177,.15);
    }

    /* Contenido full ancho */
    main{ padding:0; }                       /* quita padding del <main> */
    .content-wrap{ padding:1rem; width:100%; max-width:none; }
    .content-wrap > .card{ width:100%; max-width:none; }

    .btn-brand{ background:var(--isicon-blue); border-color:var(--isicon-blue); color:#fff; }
    .btn-brand:hover{ filter:brightness(.95); color:#fff; }
    .border-brand{ border-color:var(--isicon-blue)!important; }
    .bg-brand-soft{ background:var(--isicon-blue-soft)!important; }

    html,body{ overflow-x:hidden; }

    .user-name{ max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 768px){ .user-name{ max-width: 140px; } }

  </style>
</head>
<body class="bg-body-tertiary">
 <nav class="navbar navbar-expand-lg bg-white brand-topbar">
  <div class="container-fluid">
    <div class="d-flex align-items-center gap-2">
      <button id="sidebarToggle" class="btn btn-outline-secondary border-0">
        <i class="bi bi-list fs-4"></i>
      </button>
      <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('img/isicon.png') }}" alt="ISICON" height="24"><span>PetroIR</span>
      </a>
    </div>

    {{-- === Nombre del usuario conectado (derecha) === --}}
    <div class="ms-auto d-flex align-items-center gap-2">
      <span class="d-none d-md-inline text-secondary small">Bienvenido,</span>

      <div class="dropdown">
        <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2"
                data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle fs-5"></i>
          <span class="user-name fw-semibold">
            {{ auth()->user()->name ?? 'Usuario' }}
          </span>
          <i class="bi bi-caret-down-fill small"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li class="dropdown-header small">
            {{ auth()->user()->email ?? '' }}
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item" href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form-top').submit();">
              <i class="bi bi-box-arrow-right me-2"></i>Salir
            </a>
          </li>
        </ul>
      </div>

      <form id="logout-form-top" class="d-none" method="POST" action="{{ route('logout') }}">@csrf</form>
    </div>
  </div>
</nav>


  <!-- Aquí se dibuja el componente (incluye .app-shell) -->
  <main>
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle sidebar + persistencia
    (function(){
      const key='sbCollapsed';
      const apply = (flag) => {
        document.body.classList.toggle('sidebar-collapsed', !!flag);
        localStorage.setItem(key, flag ? '1':'0');
      };
      apply(localStorage.getItem(key)==='1');
      document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        apply(!document.body.classList.contains('sidebar-collapsed'));
      });
    })();
  </script>
  @livewireScripts
    @stack('scripts')
</body>
</html>
