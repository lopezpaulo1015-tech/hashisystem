<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Aplicación')</title>

    <!-- Estilos principales -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc.3/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

    @auth
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>
    </nav>

  <!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu" data-accordion="false">

                <!-- Pedidos -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-journal-plus"></i>
                        <p>
                            Pedidos
                            <i class="right bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('pedidos.registrar') }}" class="nav-link">
                                <p>Registrar</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pedidos.listado') }}" class="nav-link">
                                <p>Listado de Pedido</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pedidos.antiguos') }}" class="nav-link">
                                <p>Registros Antiguos</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
    @endauth

    <!-- Contenido principal -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    @auth
    <!-- Footer -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">Versión 1.0</div>
        <strong>&copy; 2024.</strong> Todos los derechos reservados.
    </footer>
    @endauth

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc.3/dist/js/adminlte.min.js"></script>
@yield('scripts')

</body>
</html>