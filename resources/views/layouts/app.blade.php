<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Taller Johan | Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root { --sidebar-width: 260px; --primary-dark: #1e293b; --accent-blue: #0047ff; }
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; overflow-x: hidden; }
        
        /* Sidebar Estilizado */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--primary-dark); 
            min-height: 100vh; 
            position: fixed;
            transition: all 0.3s ease-in-out;
            z-index: 1050;
        }
        
        .sidebar .nav-link { 
            color: #94a3b8; 
            padding: 12px 20px; 
            margin: 4px 15px;
            display: flex; 
            align-items: center; 
            border-radius: 10px; 
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active { 
            background: #334155; 
            color: #f8fafc; 
        }

        .sidebar .nav-link.active { background: var(--accent-blue); color: white; }
        .sidebar .nav-link span { margin-right: 12px; }

        /* Contenido Principal */
        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s ease-in-out; 
            min-height: 100vh;
        }

        /* Comportamiento Móvil */
        @media (max-width: 992px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; width: 100%; }
        }

        /* Tarjetas y Navbar */
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        .navbar { background: rgba(255, 255, 255, 0.9) !important; backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0; }
        .bg-soft-primary { background-color: #e0e7ff; color: #4338ca; }
        
        /* Animación suave para el logout */
        .dropdown-item:active { background-color: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
    <div id="app" class="d-flex">
        
        @auth
        <nav class="sidebar shadow" id="sidebar">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <span class="material-symbols-outlined fs-2 text-primary me-2">minor_crash</span>
                    <h4 class="fw-bold m-0 text-white">AutoSys</h4>
                </div>
            </div>

            <div class="nav flex-column mt-3">
                <a href="{{ route('home') }}" class="nav-link {{ request()->is('home') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">grid_view</span> Dashboard
                </a>
                <a href="{{ route('customers.index') }}" class="nav-link {{ request()->is('customers*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">group</span> Clientes
                </a>
                <a href="{{ route('vehicles.index') }}" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">directions_car</span> Vehículos
                </a>
                <a href="{{ route('orders.index') }}" class="nav-link {{ request()->is('orders*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">description</span> Órdenes
                </a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">
                     <span class="material-symbols-outlined">inventory_2</span> Inventario
                </a>
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                      <span class="material-symbols-outlined">analytics</span><span>Reportes</span>
                  </a>
                  <li class="nav-item">
    <li class="nav-item">
    {{-- ✅ Cambiado para que al hacer clic te lleve al Inventario/Historial de registros --}}
    <a class="nav-link {{ Request::is('sales*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
        <span class="material-symbols-outlined align-middle me-2">shopping_cart</span>
        <span>Ventas</span>
    </a>
</li>
                <hr class="mx-3 border-secondary opacity-25">

                <a class="nav-link text-danger" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="material-symbols-outlined">logout</span> Salir
                </a>
            </div>
        </nav>
        @endauth

        <div class="main-content">
            <nav class="navbar navbar-expand-lg navbar-light sticky-top py-3 px-4">
                <div class="container-fluid p-0">
                    <button type="button" id="sidebarCollapse" class="btn btn-light border d-lg-none me-3">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    
                    <h5 class="m-0 fw-bold text-secondary d-none d-md-block">
                        @yield('page_title', 'Taller Johan')
                    </h5>

                    <div class="ms-auto d-flex align-items-center">
                        <span class="badge bg-soft-primary border p-2 d-none d-sm-inline me-3">
                            {{ now()->translatedFormat('l, d M Y') }}
                        </span>

                        @auth
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center rounded-pill border py-1" type="button" data-bs-toggle="dropdown">
                                <span class="material-symbols-outlined me-2 text-primary fs-3">account_circle</span>
                                <span class="fw-semibold me-1">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-2" style="border-radius: 12px;">
                                <li>
                                    <a class="dropdown-item rounded-2" href="#">
                                        <i class="bi bi-person me-2"></i> Mi Perfil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger rounded-2 fw-bold" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        @endauth
                    </div>
                </div>
            </nav>

            <main class="p-3 p-md-4 p-lg-5">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            if(btn && sidebar) {
                btn.addEventListener('click', () => {
                    sidebar.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>