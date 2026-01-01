<!doctype html>
<html lang="es">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HASHISYSTEM</title>
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | General Form Elements" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance." />
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print" onload="this.media='all'" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
</head>
<!--end::Head-->
<!--begin::Body-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> @vite(['resources/css/app.css', 'resources/js/app.js'])

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Start Navbar Links-->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <button class="btn btn-outline-secondary theme-toggle" id="theme-toggle"><i class="bi bi-moon"></i><span id="theme-label">Claro</span></button>
                </ul>
                <!--end::Start Navbar Links-->
                <!--begin::End Navbar Links-->
                <ul class="navbar-nav ms-auto">
                    <!--begin::Fullscreen Toggle-->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>
                    <!--end::Fullscreen Toggle-->
                    <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                            <li class="user-footer">
                                <a href="#" class="btn btn-default btn-flat">Perfil</a>
                                <a href="{{ route('logout') }}" class="btn btn-default btn-flat float-end" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar Sesión</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                            <!--end::Menu Footer-->
                        </ul>
                    </li>
                    <!--end::User Menu Dropdown-->
                </ul>
                <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
        </nav>
        <!--end::Header-->
        <!--begin::Sidebar-->
        <aside class="app-sidebar bg-light-subtle text-light-emphasis" data-bs-theme="dark">
            <!-- Sidebar Brand -->
            <div class="sidebar-brand">
                <a href="../index.html" class="brand-link">
                    <img src="../assets/img/logohashi.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">HASHISYSTEM</span>
                </a>
            </div>

            <!-- Sidebar Wrapper -->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" role="navigation" id="navigation" data-lte-toggle="treeview" data-accordion="false">

                        <!-- Panel Principal (independiente) -->
                        <li class="nav-item">
                            <a href="/dashboard" class="nav-link">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <!-- Registro de Pedido -->
                     <li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon bi bi-journal-plus"></i>
        <p>
            Pedidos
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('pedidos.registrar') }}" class="nav-link">
                <p>Registrar Pedido</p>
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


                        <!-- Caja -->
                        <li class="nav-item">
                            <a href="/caja/cuadre" class="nav-link">
                                <i class="nav-icon bi bi-cash-stack"></i>
                                <p>Cuadre de Caja</p>
                            </a>
                        </li>

                        <!-- Clientes -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Clientes</p>
                            </a>
                        </li>

                        <!-- Promociones -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-stars"></i>
                                <p>Promociones <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/promociones/agregar" class="nav-link">
                                        <p>Agregar Promociones</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Informes -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-bar-chart-line"></i>
                                <p>Reportes <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/informes/reporte1" class="nav-link">
                                        <p>Ordenes Pendientes</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/informes/reporte2" class="nav-link">
                                        <p>Gastos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/informes/reporte3" class="nav-link">
                                        <p>General</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Servicios</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Cuadres Caja</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Ordenes Mensuales</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Almacen</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Anulados</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Registro y Entregas</p>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Pagos</p>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a href="/informes/reporte4" class="nav-link">
                                        <p>Descuento Directo</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Ajustes -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-gear"></i>
                                <p>Ajustes <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/ajustes/opcion1" class="nav-link">
                                        <p>Usuarios</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion2" class="nav-link">
                                        <p>Negocio</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion3" class="nav-link">
                                        <p>Personal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion4" class="nav-link">
                                        <p>Roles de Personal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion1" class="nav-link">
                                        <p>Servicios</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion2" class="nav-link">
                                        <p>Categorias</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion3" class="nav-link">
                                        <p>Tipos de Gastos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion4" class="nav-link">
                                        <p>Puntos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion3" class="nav-link">
                                        <p>Cargo Extra(IMPUESTO)</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ajustes/opcion4" class="nav-link">
                                        <p>Metas</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!--end::Sidebar-->
        <!--begin::App Main-->
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Listado de Pedidos</h3>
                        </div>
                        <div class="col-sm-6">
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content Header-->
            <!--begin::App Content-->
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row g-4">
                        <!--begin::Col-->
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-12">
                            <!--Aqui va el codigo del grafico -->

                            <div class="row">
                                <!--begin::Col-->
                                <div class="col-lg-3 col-6">
                                </div>
                                <!--end::Col-->
                                <div class="col-lg-3 col-6">
                                </div>
                                <!--end::Col-->
                                <div class="col-lg-3 col-6">
                                </div>
                                <!--end::Col-->
                                <div class="col-lg-3 col-6">
                                </div>
                                <!--end::Col-->
                            </div>
                        </div>
                        <!--begin::Col-->
                        <div class="col-md-4">
                            <!--begin::Form Validation-->
                            <div class="card card-info card-outline mb-4">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Paso 1 : Informacion del cliente</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Form-->
                                <form class="needs-validation" novalidate>
                                    <!--begin::Body-->
                                    <div class="card-body">
                                        <!--begin::Row-->
                                        <div class="row g-3">
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">Fecha de Ingreso</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">Buscar Cliente Frecuente</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-6">
                                                <label for="validationCustom01" class="form-label">Nombres</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-6">
                                                <label for="validationCustom02" class="form-label">Apellidos</label>
                                                <input type="text" class="form-control" id="validationCustom02" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                              <div class="col-md-6">
                                                <label for="validationCustom01" class="form-label">Dirección</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-6">
                                                <label for="validationCustom02" class="form-label">Celular</label>
                                                <input type="text" class="form-control" id="validationCustom02" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                             <!--begin::Col-->
                                            <div class="col-md-6">
                                                <label for="validationCustom02" class="form-label">Documento de Identidad</label>
                                                <input type="text" class="form-control" id="validationCustom02" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                             <!--begin::Col-->
                                            <div class="col-md-6">
                                                <label for="validationCustom02" class="form-label">Documento Fiscal</label>
                                                <input type="text" class="form-control" id="validationCustom02" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--end::Row-->
                                    </div>
                                    <!--end::Body-->
                                    <!--begin::Footer-->
                                    <div class="card-footer">
                                        <button class="btn btn-info" type="submit">Enviar</button>
                                    </div>
                                    <!--end::Footer-->
                                </form>
                                <!--end::Form-->
                                <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    																		                    (() => {
                                    																		                      'use strict';
                                    																		
                                    																		                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                    																		                      const forms = document.querySelectorAll('.needs-validation');
                                    																		
                                    																		                      // Loop over them and prevent submission
                                    																		                      Array.from(forms).forEach((form) => {
                                    																		                        form.addEventListener(
                                    																		                          'submit',
                                    																		                          (event) => {
                                    																		                            if (!form.checkValidity()) {
                                    																		                              event.preventDefault();
                                    																		                              event.stopPropagation();
                                    																		                            }
                                    																		
                                    																		                            form.classList.add('was-validated');
                                    																		                          },
                                    																		                          false,
                                    																		                        );
                                    																		                      });
                                    																		                    })();
                                </script>
                                <!--end::JavaScript-->
                            </div>
                            <!--end::Form Validation-->
                        </div>
                        <!--end::Col-->
                         <!--begin::Col-->
                        <div class="col-md-4">
                            <!--begin::Form Validation-->
                            <div class="card card-info card-outline mb-4">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Paso 2 : ¿Qué trajo el cliente?</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Form-->
                                <form class="needs-validation" novalidate>
                                    <!--begin::Body-->
                                    <div class="card-body">
                                        <!--begin::Row-->
                                        <div class="row g-3">
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">Productos y Servicios</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--end::Row-->
                                    </div>
                                    <!--end::Body-->
                                    <!--begin::Footer-->
                                    <div class="card-footer">
                                        <button class="btn btn-info" type="submit">Enviar</button>
                                    </div>
                                    <!--end::Footer-->
                                </form>
                                <!--end::Form-->
                                <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    																		                    (() => {
                                    																		                      'use strict';
                                    																		
                                    																		                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                    																		                      const forms = document.querySelectorAll('.needs-validation');
                                    																		
                                    																		                      // Loop over them and prevent submission
                                    																		                      Array.from(forms).forEach((form) => {
                                    																		                        form.addEventListener(
                                    																		                          'submit',
                                    																		                          (event) => {
                                    																		                            if (!form.checkValidity()) {
                                    																		                              event.preventDefault();
                                    																		                              event.stopPropagation();
                                    																		                            }
                                    																		
                                    																		                            form.classList.add('was-validated');
                                    																		                          },
                                    																		                          false,
                                    																		                        );
                                    																		                      });
                                    																		                    })();
                                </script>
                                <!--end::JavaScript-->
                            </div>
                            <!--end::Form Validation-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-4">
                            <!--begin::Form Validation-->
                            <div class="card card-info card-outline mb-4">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Paso 3 : ¿Para cuando estara Listo?</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Form-->
                                <form class="needs-validation" novalidate>
                                    <!--begin::Body-->
                                    <div class="card-body">
                                        <!--begin::Row-->
                                        <div class="row g-3">
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">Fecha de Entrega</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--end::Row-->
                                    </div>
                                    <!--end::Body-->
                                    <!--begin::Footer-->
                                    <div class="card-footer">
                                        <button class="btn btn-info" type="submit">Enviar</button>
                                    </div>
                                    <!--end::Footer-->
                                </form>
                                <!--end::Form-->
                                <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    																		                    (() => {
                                    																		                      'use strict';
                                    																		
                                    																		                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                    																		                      const forms = document.querySelectorAll('.needs-validation');
                                    																		
                                    																		                      // Loop over them and prevent submission
                                    																		                      Array.from(forms).forEach((form) => {
                                    																		                        form.addEventListener(
                                    																		                          'submit',
                                    																		                          (event) => {
                                    																		                            if (!form.checkValidity()) {
                                    																		                              event.preventDefault();
                                    																		                              event.stopPropagation();
                                    																		                            }
                                    																		
                                    																		                            form.classList.add('was-validated');
                                    																		                          },
                                    																		                          false,
                                    																		                        );
                                    																		                      });
                                    																		                    })();
                                </script>
                                <!--end::JavaScript-->
                            </div>
                            <!--end::Form Validation-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-4">
                            <!--begin::Form Validation-->
                            <div class="card card-info card-outline mb-4">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Paso 4 : ¿Deseas Agregar Descuento?</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Form-->
                                <form class="needs-validation" novalidate>
                                    <!--begin::Body-->
                                    <div class="card-body">
                                        <!--begin::Row-->
                                        <div class="row g-3">
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">SI-NO</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--end::Row-->
                                    </div>
                                    <!--end::Body-->
                                    <!--begin::Footer-->
                                    <div class="card-footer">
                                        <button class="btn btn-info" type="submit">Enviar</button>
                                    </div>
                                    <!--end::Footer-->
                                </form>
                                <!--end::Form-->
                                <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    																		                    (() => {
                                    																		                      'use strict';
                                    																		
                                    																		                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                    																		                      const forms = document.querySelectorAll('.needs-validation');
                                    																		
                                    																		                      // Loop over them and prevent submission
                                    																		                      Array.from(forms).forEach((form) => {
                                    																		                        form.addEventListener(
                                    																		                          'submit',
                                    																		                          (event) => {
                                    																		                            if (!form.checkValidity()) {
                                    																		                              event.preventDefault();
                                    																		                              event.stopPropagation();
                                    																		                            }
                                    																		
                                    																		                            form.classList.add('was-validated');
                                    																		                          },
                                    																		                          false,
                                    																		                        );
                                    																		                      });
                                    																		                    })();
                                </script>
                                <!--end::JavaScript-->
                            </div>
                            <!--end::Form Validation-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-4">
                            <!--begin::Form Validation-->
                            <div class="card card-info card-outline mb-4">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Paso 5 : Agregar Pago</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Form-->
                                <form class="needs-validation" novalidate>
                                    <!--begin::Body-->
                                    <div class="card-body">
                                        <!--begin::Row-->
                                        <div class="row g-3">
                                              <!--begin::Col-->
                                            <div class="col-md-12">
                                                <label for="validationCustom01" class="form-label">PAGO</label>
                                                <input type="text" class="form-control" id="validationCustom01" required />
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--end::Row-->
                                    </div>
                                    <!--end::Body-->
                                    <!--begin::Footer-->
                                    <div class="card-footer">
                                        <button class="btn btn-info" type="submit">Enviar</button>
                                    </div>
                                    <!--end::Footer-->
                                </form>
                                <!--end::Form-->
                                <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    																		                    (() => {
                                    																		                      'use strict';
                                    																		
                                    																		                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                    																		                      const forms = document.querySelectorAll('.needs-validation');
                                    																		
                                    																		                      // Loop over them and prevent submission
                                    																		                      Array.from(forms).forEach((form) => {
                                    																		                        form.addEventListener(
                                    																		                          'submit',
                                    																		                          (event) => {
                                    																		                            if (!form.checkValidity()) {
                                    																		                              event.preventDefault();
                                    																		                              event.stopPropagation();
                                    																		                            }
                                    																		
                                    																		                            form.classList.add('was-validated');
                                    																		                          },
                                    																		                          false,
                                    																		                        );
                                    																		                      });
                                    																		                    })();
                                </script>
                                <!--end::JavaScript-->
                            </div>
                            <!--end::Form Validation-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content-->
        </main>
        <!--end::App Main-->
        <!--begin::Footer-->
        <footer class="app-footer">
            <!--begin::To the end-->
            <div class="float-end d-none d-sm-inline">Versionbeta</div>
            <!--end::To the end-->
            <!--begin::Copyright-->
            <strong>
          Copyright &copy; 2026&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">HASHISYSTEM</a>.
        </strong> Todos los derechos reservados.
            <!--end::Copyright-->
        </footer>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(Bootstrap 5)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="../js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
        // Define el selector para el elemento que requiere barras de desplazamiento personalizadas
        		    const SIDEBAR_SELECTOR = '.sidebar-wrapper';
        		
        		    // Configuración centralizada para la librería OverlayScrollbars
        		    const SCROLLBAR_CONFIG = {
        		        theme: 'os-theme-light',
        		        autoHide: 'leave', // Se oculta cuando no está en uso
        		        clickScroll: true,  // Permite hacer clic en la pista para desplazarse
        		    };
        		
        		    /**
        		     * Inicializa las barras de desplazamiento personalizadas en el sidebar.
        		     */
        		    function initializeCustomScrollbars() {
        		        // Comprobación de seguridad: Asegura que la librería global está cargada.
        		        if (typeof OverlayScrollbarsGlobal === 'undefined' || 
        		            !OverlayScrollbarsGlobal.OverlayScrollbars) {
        		            console.warn('Advertencia: La librería OverlayScrollbarsGlobal no está disponible.');
        		            return;
        		        }
        		
        		        // Busca el elemento contenedor del sidebar
        		        const sidebarWrapper = document.querySelector(SIDEBAR_SELECTOR);
        		
        		        // Inicializa solo si el elemento existe
        		        if (sidebarWrapper) {
        		            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
        		                scrollbars: SCROLLBAR_CONFIG
        		            });
        		            // console.log('Barras de desplazamiento personalizadas inicializadas en:', SIDEBAR_SELECTOR);
        		        }
        		    }
        		
        		    // Ejecuta la función una vez que la estructura DOM esté completamente cargada
        		    document.addEventListener('DOMContentLoaded', initializeCustomScrollbars);
    </script>

    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
</body>
<!--end::Body-->

</html>