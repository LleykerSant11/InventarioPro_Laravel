<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventarioPRO | @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Bebas+Neue&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ════ VARIABLES ════ */
        :root {
            --c-bg:        #ffffff;
            --c-bg2:       #f4f4f4;
            --c-surface:   #ffffff;
            --c-border:    #dee2e6;
            --c-text:      #1a1a1a;
            --c-text-muted:#6c757d;
            --c-primary:   #c0392b;
            --c-primary-d: #922b21;
            --c-sidebar:   #1a1a1a;
            --c-navbar:    #1a1a1a;
            --c-footer:    #f4f4f4;
            --c-footer-t:  #1a1a1a;
            --c-thead-bg:  #212529;
            --c-thead-txt: #ffffff;
        }
        [data-theme="dark"] {
            --c-bg:        #121212;
            --c-bg2:       #1e1e1e;
            --c-surface:   #1e1e1e;
            --c-border:    #3a3a3a;
            --c-text:      #e8e8e8;
            --c-text-muted:#999999;
            --c-primary:   #e74c3c;
            --c-primary-d: #c0392b;
            --c-sidebar:   #0d0d0d;
            --c-navbar:    #0d0d0d;
            --c-footer:    #1a1a1a;
            --c-footer-t:  #999999;
            --c-thead-bg:  #2c2c2c;
            --c-thead-txt: #e8e8e8;
        }

        /* ════ BASE ════ */
        body, .wrapper { background: var(--c-bg) !important; color: var(--c-text) !important; transition: background .25s, color .25s; }

        /* ════ NAVBAR ════ */
        .main-header.navbar { background: var(--c-navbar) !important; border-bottom: 2px solid var(--c-primary) !important; }

        /* ════ SIDEBAR ════ */
        .main-sidebar, .main-sidebar .os-viewport { background: var(--c-sidebar) !important; }
        .brand-link { background: var(--c-primary) !important; border-bottom: 1px solid var(--c-primary-d) !important; }
        .sidebar .nav-link { color: #cccccc !important; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: var(--c-primary) !important; color: #fff !important; border-radius: 4px; }
        .sidebar .nav-link .nav-icon { color: #888 !important; }
        .sidebar .nav-link:hover .nav-icon, .sidebar .nav-link.active .nav-icon { color: #fff !important; }

        /* ════ CONTENT ════ */
        .content-wrapper { background: var(--c-bg) !important; }
        .content-header h1 { color: var(--c-text) !important; }

        /* ════ CARDS ════ */
        .card { background: var(--c-surface) !important; border: 1px solid var(--c-border) !important; }
        .card-header { background: var(--c-bg2) !important; border-bottom: 1px solid var(--c-border) !important; }
        .card-header .card-title, .card-header h3, .card-header h5 { color: var(--c-text) !important; }
        .card-body { color: var(--c-text) !important; }
        .card-footer { background: var(--c-bg2) !important; border-top: 1px solid var(--c-border) !important; color: var(--c-text-muted) !important; }
        /* card variantes de color (card-danger, card-warning, etc.) */
        [data-theme="dark"] .card-danger > .card-header  { background: #5a1a1a !important; color: #f5c6cb !important; }
        [data-theme="dark"] .card-warning > .card-header { background: #4a3800 !important; color: #ffeeba !important; }

        /* ════ TABLAS ════ */
        .table { color: var(--c-text) !important; background: transparent !important; }
        /* thead: todas las variantes usadas */
        .table > thead > tr > th,
        .table thead th { background: var(--c-thead-bg) !important; color: var(--c-thead-txt) !important; border-color: var(--c-border) !important; }
        .table > tbody > tr > td,
        .table > tbody > tr > th,
        .table > tfoot > tr > td { color: var(--c-text) !important; border-color: var(--c-border) !important; background: transparent; }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background: var(--c-bg2) !important; color: var(--c-text) !important; }
        .table-hover > tbody > tr:hover > * { background: rgba(192,57,43,.08) !important; color: var(--c-text) !important; }
        [data-theme="dark"] .table-hover > tbody > tr:hover > * { background: rgba(231,76,60,.13) !important; }

        /* ════ FORMS ════ */
        .form-control, .custom-select {
            background: var(--c-surface) !important;
            color: var(--c-text) !important;
            border-color: var(--c-border) !important;
        }
        .form-control:focus, .custom-select:focus {
            border-color: var(--c-primary) !important;
            box-shadow: 0 0 0 .2rem rgba(192,57,43,.2) !important;
        }
        .form-control::placeholder { color: var(--c-text-muted) !important; }
        select.form-control option { background: var(--c-surface); color: var(--c-text); }
        label { color: var(--c-text) !important; }
        .custom-file-label { background: var(--c-surface) !important; color: var(--c-text-muted) !important; border-color: var(--c-border) !important; }
        .custom-file-label::after { background: var(--c-bg2) !important; color: var(--c-text) !important; border-left-color: var(--c-border) !important; }
        [data-theme="dark"] .input-group-text { background: #2a2a2a !important; border-color: var(--c-border) !important; color: var(--c-text) !important; }

        /* ════ BOTONES ════ */
        .btn-primary { background: var(--c-primary) !important; border-color: var(--c-primary-d) !important; color: #fff !important; }
        .btn-primary:hover { background: var(--c-primary-d) !important; }
        [data-theme="dark"] .btn-secondary { background: #2e2e2e !important; border-color: #4a4a4a !important; color: #ddd !important; }
        [data-theme="dark"] .btn-secondary:hover { background: #3a3a3a !important; }
        [data-theme="dark"] .btn-outline-secondary { border-color: #555 !important; color: #ccc !important; background: transparent !important; }
        [data-theme="dark"] .btn-outline-secondary:hover { background: #2e2e2e !important; color: #fff !important; }
        [data-theme="dark"] .btn-outline-danger { border-color: var(--c-primary) !important; color: var(--c-primary) !important; }
        [data-theme="dark"] .btn-outline-danger:hover { background: var(--c-primary) !important; color: #fff !important; }
        [data-theme="dark"] .btn-info { filter: brightness(.85); }

        /* ════ MODALES ════ */
        .modal-dark-fix { background: var(--c-surface) !important; color: var(--c-text) !important; }
        .modal-dark-fix .modal-header { background: var(--c-bg2) !important; border-color: var(--c-border) !important; }
        .modal-dark-fix .modal-title { color: var(--c-text) !important; }
        .modal-dark-fix .modal-body  { color: var(--c-text) !important; }
        .modal-dark-fix .close { color: var(--c-text) !important; text-shadow: none; opacity: .7; }
        .modal-dark-fix .close:hover { opacity: 1; }
        [data-theme="dark"] .modal-backdrop { opacity: .65; }

        /* ════ DROPDOWN USUARIO ════ */
        [data-theme="dark"] .dropdown-menu { background: var(--c-surface) !important; border-color: var(--c-border) !important; box-shadow: 0 4px 16px rgba(0,0,0,.5) !important; }
        [data-theme="dark"] .dropdown-item { color: var(--c-text) !important; background: transparent; }
        [data-theme="dark"] .dropdown-item:hover { background: var(--c-bg2) !important; color: var(--c-text) !important; }
        [data-theme="dark"] .dropdown-menu .font-weight-bold { color: var(--c-text) !important; }
        [data-theme="dark"] .dropdown-menu small { color: var(--c-text-muted) !important; }
        [data-theme="dark"] .dropdown-menu .border-bottom { border-color: var(--c-border) !important; }

        /* ════ BADGES ════ */
        [data-theme="dark"] .badge-secondary { background: #444 !important; color: #ddd !important; }
        [data-theme="dark"] .badge-light     { background: #333 !important; color: #ddd !important; }

        /* ════ ALERTS ════ */
        [data-theme="dark"] .alert-success { background: #1a3a2a !important; border-color: #2ecc71 !important; color: #5dde9a !important; }
        [data-theme="dark"] .alert-danger  { background: #3a1a1a !important; border-color: #e74c3c !important; color: #f08080 !important; }
        [data-theme="dark"] .alert .close  { color: inherit !important; text-shadow: none; }

        /* ════ PAGINACIÓN ════ */
        [data-theme="dark"] .pagination .page-link { background: var(--c-surface) !important; border-color: var(--c-border) !important; color: var(--c-text) !important; }
        [data-theme="dark"] .pagination .page-item.active .page-link { background: var(--c-primary) !important; border-color: var(--c-primary) !important; color: #fff !important; }
        [data-theme="dark"] .pagination .page-item.disabled .page-link { color: var(--c-text-muted) !important; }

        /* ════ INFO-BOX / SMALL-BOX (dashboard) ════ */
        [data-theme="dark"] .info-box { background: var(--c-surface) !important; }
        [data-theme="dark"] .info-box-text, [data-theme="dark"] .info-box-number { color: var(--c-text) !important; }
        [data-theme="dark"] .small-box { filter: brightness(.88); }
        [data-theme="dark"] .small-box p, [data-theme="dark"] .small-box h3 { color: #fff !important; }

        /* ════ FOOTER ════ */
        .main-footer { background: var(--c-footer) !important; color: var(--c-footer-t) !important; border-top: 1px solid var(--c-border) !important; }

        /* ════ MISC ════ */
        [data-theme="dark"] code { background: #2a2a2a !important; color: #e74c3c !important; padding: 1px 5px; border-radius: 3px; }
        [data-theme="dark"] .img-thumbnail { background: var(--c-bg2) !important; border-color: var(--c-border) !important; }
        [data-theme="dark"] .text-dark { color: var(--c-text) !important; }
        [data-theme="dark"] .text-muted { color: var(--c-text-muted) !important; }
        [data-theme="dark"] hr { border-color: var(--c-border) !important; }
        [data-theme="dark"] p, [data-theme="dark"] strong { color: var(--c-text) !important; }

        /* ════ TIPOGRAFÍAS ════ */
        /* Base: Inter para todo el sistema */
        body, .wrapper, p, td, th, label, input, select, textarea, .form-control,
        .btn, .dropdown-item, .alert, .badge, .card-body, .modal-body {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.875rem;
        }

        /* Rajdhani: títulos, headers, sidebar, navbar */
        h1, h2, h3, h4, h5, h6,
        .card-title,
        .modal-title,
        .content-header h1,
        .brand-text,
        .nav-sidebar > .nav-item > .nav-link > p,
        .info-box-text,
        .small-box h3 {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        /* Tamaños de títulos */
        .content-header h1 {
            font-size: 1.75rem !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--c-text) !important;
        }
        .card-title { font-size: 1.1rem !important; letter-spacing: 0.04em; }
        .modal-title { font-size: 1.15rem !important; }

        /* Brand: Rajdhani bold */
        .brand-text {
            font-size: 1.3rem !important;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Sidebar nav items */
        .nav-sidebar .nav-link p {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600;
            font-size: 0.95rem !important;
            letter-spacing: 0.04em;
        }
        .nav-sidebar .nav-treeview .nav-link p {
            font-weight: 500;
            font-size: 0.88rem !important;
            letter-spacing: 0.02em;
        }

        /* Thead: Rajdhani uppercase */
        .table > thead > tr > th,
        .table thead th {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 700 !important;
            font-size: 0.82rem !important;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Números grandes (dashboard info-box, small-box) */
        .info-box-number,
        .small-box h3 {
            font-family: 'Bebas Neue', cursive !important;
            font-size: 2rem !important;
            letter-spacing: 0.05em;
        }

        /* Código SKU y valores monetarios */
        code, .font-mono {
            font-family: 'JetBrains Mono', monospace !important;
            font-size: 0.82rem;
        }

        /* Botones: Rajdhani semibold */
        .btn {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600 !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.8rem !important;
        }
        .btn-sm, .btn-xs {
            font-size: 0.75rem !important;
            letter-spacing: 0.04em;
        }

        /* Badges */
        .badge {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600 !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Card footer y texto muted */
        .card-footer, .text-muted, .text-sm {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.78rem !important;
        }

        /* Navbar usuario */
        .navbar .nav-link span {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600;
            letter-spacing: 0.04em;
            font-size: 0.95rem;
        }

        /* Toggle tema */
        #themeToggle {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 0.78rem !important;
        }

        /* Footer */
        .main-footer {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.78rem !important;
        }
        .main-footer strong {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 700;
            letter-spacing: 0.06em;
            font-size: 0.9rem !important;
        }

        /* Dropdown menú */
        .dropdown-menu .font-weight-bold {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 700;
            font-size: 1rem !important;
            letter-spacing: 0.04em;
        }
        .dropdown-item {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.85rem !important;
        }

        /* Inputs y labels */
        label {
            font-family: 'Rajdhani', sans-serif !important;
            font-weight: 600 !important;
            font-size: 0.85rem !important;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        .form-control, select.form-control, textarea.form-control {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.875rem !important;
        }

        /* ════ TOGGLE TEMA ════ */
        #themeToggle {
            background: transparent;
            border: 1px solid rgba(255,255,255,.4);
            color: #fff;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: .8rem;
            cursor: pointer;
            transition: background .2s;
        }
        #themeToggle:hover { background: var(--c-primary); border-color: var(--c-primary); }

        /* ════ PALETA ════ */
        .palette-swatch {
            width: 18px; height: 18px;
            border-radius: 50%;
            display: inline-block;
            cursor: pointer;
            border: 2px solid transparent;
            transition: transform .15s, border-color .15s;
            vertical-align: middle;
        }
        .palette-swatch:hover, .palette-swatch.active { transform: scale(1.25); border-color: #fff; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto align-items-center" style="gap:10px">

            {{-- Paleta de colores --}}
            <li class="nav-item d-flex align-items-center" style="gap:6px">
                <span class="palette-swatch active" data-primary="#c0392b" data-primary-d="#922b21" title="Rojo" style="background:#c0392b"></span>
                <span class="palette-swatch" data-primary="#1a1a1a" data-primary-d="#000000" title="Negro" style="background:#1a1a1a"></span>
                <span class="palette-swatch" data-primary="#7f8c8d" data-primary-d="#5d6d7e" title="Gris" style="background:#7f8c8d"></span>
                <span class="palette-swatch" data-primary="#922b21" data-primary-d="#7b241c" title="Rojo oscuro" style="background:#922b21"></span>
                <span class="palette-swatch" data-primary="#e74c3c" data-primary-d="#c0392b" title="Rojo vivo" style="background:#e74c3c"></span>
            </li>

            {{-- Toggle modo oscuro --}}
            <li class="nav-item">
                <button id="themeToggle"><i class="fas fa-moon mr-1"></i><span id="themeLabel">Oscuro</span></button>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-toggle="dropdown">
                    <span class="d-flex align-items-center justify-content-center rounded-circle mr-2"
                          style="width:32px;height:32px;background:var(--c-primary);font-weight:700;font-size:.85rem;color:#fff">
                        {{ strtoupper(substr(session('usuario')->name ?? 'U', 0, 1)) }}
                    </span>
                    <span class="text-white d-none d-md-inline">
                        {{ session('usuario')->name ?? 'Invitado' }}
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" style="min-width:200px">
                    <div class="px-3 py-2 border-bottom">
                        <div class="font-weight-bold">{{ session('usuario')->name ?? '—' }}</div>
                        <small class="text-muted">{{ session('usuario')->email ?? '' }}</small><br>
                        <span class="badge badge-secondary mt-1">{{ ucfirst(session('usuario')->rol ?? 'usuario') }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i>Cerrar sesión
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <i class="fas fa-boxes fa-lg ml-2 text-white"></i>
            <span class="brand-text font-weight-bold ml-2 text-white">Inventario<span style="color:#ffe082">PRO</span></span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.productos','admin.categorias','admin.almacenes','admin.lotes','admin.kardex') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.productos','admin.categorias','admin.almacenes','admin.lotes','admin.kardex') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-warehouse"></i><p>Inventario<i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('admin.productos') }}" class="nav-link {{ request()->routeIs('admin.productos') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Productos</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.categorias') }}" class="nav-link {{ request()->routeIs('admin.categorias') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Categorías</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.almacenes') }}" class="nav-link {{ request()->routeIs('admin.almacenes') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Almacenes</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.lotes') }}" class="nav-link {{ request()->routeIs('admin.lotes') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Lotes</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.kardex') }}" class="nav-link {{ request()->routeIs('admin.kardex') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Kardex</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.compras*','admin.proveedores') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.compras*','admin.proveedores') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-basket"></i><p>Compras<i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('admin.compras') }}" class="nav-link {{ request()->routeIs('admin.compras') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Lista Compras</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.proveedores') }}" class="nav-link {{ request()->routeIs('admin.proveedores') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Proveedores</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.ventas*','admin.clientes','admin.cajas*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.ventas*','admin.clientes','admin.cajas*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register"></i><p>Ventas<i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('admin.cajas.turno') }}" class="nav-link {{ request()->routeIs('admin.cajas.turno') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Mi Caja</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.ventas') }}" class="nav-link {{ request()->routeIs('admin.ventas') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Lista Ventas</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.clientes') }}" class="nav-link {{ request()->routeIs('admin.clientes') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Clientes</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.cajas') }}" class="nav-link {{ request()->routeIs('admin.cajas') && !request()->routeIs('admin.cajas.turno') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Historial Cajas</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-bar"></i><p>Reportes</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i><p>Usuarios</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.configuracion') }}" class="nav-link {{ request()->routeIs('admin.configuracion') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cogs"></i><p>Configuración</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- Contenido --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">@yield('title')</h1>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer text-sm">
        <strong>InventarioPRO</strong> &copy; {{ date('Y') }} — MAK-PC ENTERPRISES S.A.C.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

{{-- Datos de configuración para PDFs --}}
@php $cfg = \App\Models\Configuracion::first(); @endphp
<script>
window._CFG = {
    empresa : '{{ addslashes($cfg->nombre_empresa ?? "InventarioPRO") }}',
    moneda  : '{{ $cfg->moneda ?? "PEN" }}',
    logo    : '{{ $cfg->logo_path ? asset("storage/".$cfg->logo_path) : "" }}'
};

/**
 * Dibuja el encabezado corporativo en un doc jsPDF.
 * @param {object} doc  - instancia jsPDF
 * @param {string} titulo - título del reporte
 * @param {boolean} landscape
 * @returns {number} Y donde termina el encabezado
 */
window.pdfHeader = async function(doc, titulo, landscape) {
    const pageW = landscape ? 297 : 210;
    const now   = new Date();
    const fecha = now.toLocaleDateString('es-PE', {day:'2-digit',month:'2-digit',year:'numeric'});
    const hora  = now.toLocaleTimeString('es-PE', {hour:'2-digit',minute:'2-digit',second:'2-digit'});

    // Fondo encabezado
    doc.setFillColor(192, 57, 43);
    doc.rect(0, 0, pageW, 22, 'F');

    // Logo (si existe)
    let logoEndX = 14;
    if (window._CFG.logo) {
        try {
            const imgData = await toBase64(window._CFG.logo);
            doc.addImage(imgData, 'JPEG', 4, 2, 18, 18);
            logoEndX = 26;
        } catch(e) { /* sin logo */ }
    }

    // Nombre empresa
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(13);
    doc.setFont(undefined, 'bold');
    doc.text(window._CFG.empresa, logoEndX, 10);

    // Título reporte
    doc.setFontSize(9);
    doc.setFont(undefined, 'normal');
    doc.text(titulo, logoEndX, 17);

    // Fecha y hora (derecha)
    doc.setFontSize(8);
    doc.text(fecha + '  ' + hora, pageW - 14, 10, { align: 'right' });
    doc.text('Moneda: ' + window._CFG.moneda, pageW - 14, 17, { align: 'right' });

    // Línea separadora
    doc.setDrawColor(150, 20, 10);
    doc.setLineWidth(0.5);
    doc.line(0, 22, pageW, 22);

    doc.setTextColor(30, 30, 30);
    doc.setFont(undefined, 'normal');
    return 28; // Y de inicio del contenido
};

window.toBase64 = function(url) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.crossOrigin = 'Anonymous';
        img.onload = function() {
            const c = document.createElement('canvas');
            c.width = img.width; c.height = img.height;
            c.getContext('2d').drawImage(img, 0, 0);
            resolve(c.toDataURL('image/jpeg'));
        };
        img.onerror = reject;
        img.src = url;
    });
};
</script>

<script>
(function () {
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const lbl  = document.getElementById('themeLabel');

    // Restaurar tema guardado
    const saved = localStorage.getItem('theme') || 'light';
    applyTheme(saved);

    btn.addEventListener('click', function () {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem('theme', next);
    });

    function applyTheme(t) {
        html.setAttribute('data-theme', t);
        if (t === 'dark') {
            lbl.textContent = 'Claro';
            btn.querySelector('i').className = 'fas fa-sun mr-1';
        } else {
            lbl.textContent = 'Oscuro';
            btn.querySelector('i').className = 'fas fa-moon mr-1';
        }
    }

    // Paleta de colores
    document.querySelectorAll('.palette-swatch').forEach(function (sw) {
        sw.addEventListener('click', function () {
            const p  = this.dataset.primary;
            const pd = this.dataset.primaryD;
            html.style.setProperty('--c-primary',   p);
            html.style.setProperty('--c-primary-d', pd);
            html.style.setProperty('--c-sidebar-h', p);
            document.querySelectorAll('.palette-swatch').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            localStorage.setItem('palette', JSON.stringify({ p, pd }));
        });
    });

    // Restaurar paleta guardada
    const pal = JSON.parse(localStorage.getItem('palette') || 'null');
    if (pal) {
        html.style.setProperty('--c-primary',   pal.p);
        html.style.setProperty('--c-primary-d', pal.pd);
        html.style.setProperty('--c-sidebar-h', pal.p);
        document.querySelectorAll('.palette-swatch').forEach(function (sw) {
            sw.classList.toggle('active', sw.dataset.primary === pal.p);
        });
    }
})();
</script>

@stack('scripts')
</body>
</html>
