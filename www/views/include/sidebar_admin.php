<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/UserModel.php';

$id_user       = $_SESSION['id_user'] ?? null;
$id_rol        = $_SESSION['id_rol'] ?? null;
$username      = $_SESSION['username'] ?? 'Usuario';
$nombreUsuario = $_SESSION['name'] ?? 'Usuario';


$roles = getAllRoles();
$rolNombre = 'Sin rol';

foreach ($roles as $rol) {
    if ($rol['id_rol'] == $id_rol) {
        $rolNombre = $rol['rol_type'];
        break; // terminamos el bucle cuando lo encontramos
    }
}

?>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <?php if ($id_rol == 1): ?>
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../superadmin/dashboardAdmin.php">
                <div class="sidebar-brand-text mx-3">COOPERAR <sup>ADMIN</sup></div>
            </a>
            <?php endif; ?>
            <?php if ($id_rol == 2 || $id_rol == 3): ?>
                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../institutions/dashboard.php">
                <div class="sidebar-brand-text mx-3">COOPERAR <sup>Instituto</sup></div>
            </a>

            <?php endif; ?>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- SOLO PARA ROL 1 (Admin): Instituciones -->
            <?php if ($id_rol == 1): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInstituciones"
                    aria-expanded="true" aria-controls="collapseInstituciones">
                    <i class="fas fa-fw fa-building"></i>
                    <span>Instituciones</span>
                </a>
                <div id="collapseInstituciones" class="collapse" aria-labelledby="headingInstituciones" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="../superadmin/institutions_list.php">📋 Ver todas</a>
                        <!-- <a class="collapse-item" href="../superadmin/institutions_new.php">➕ Nueva Institución</a> -->
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../superadmin/shift.php">
                    <i class="fas fa-fw fa-clock"></i> <span>Gestión de Turnos</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../superadmin/payment_methods.php">
                    <i class="fas fa-fw fa-money-bill-wave"></i> <span>Métodos de Pago</span>
                </a>
            </li>
            <?php endif; ?>


            <!-- Para ROL 1 y ROL 2: Usuarios (collapse) -->
            <?php if ($id_rol == 1 || $id_rol == 2): ?>
                <!-- Menú Usuarios -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsuarios"
                        aria-expanded="true" aria-controls="collapseUsuarios">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Usuarios</span>
                    </a>
                    <div id="collapseUsuarios" class="collapse" aria-labelledby="headingUsuarios" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="../users/users_list.php">📋 Ver todos</a>
                            <!-- <a class="collapse-item" href="../users/usersAdmin_new.php">➕ Agregar nuevo</a> -->
                        </div>
                    </div>
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2, 3])): ?>
                <!-- Menú Cursos -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="../institutions/activities_new.php">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Cursos</span>
                        
                    </a>
                    <!-- <div id="collapseCursos" class="collapse" aria-labelledby="headingCursos" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="../institutions/activities_new.php">➕ Agregar nuevo</a>
                        </div>
                    </div> -->
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2])): ?>
                <!-- Menú Cursos -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="../institutions/quota_list.php">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Valor cuota</span>
                        
                    </a>
                    <!-- <div id="collapseCursos" class="collapse" aria-labelledby="headingCursos" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="../institutions/activities_new.php">➕ Agregar nuevo</a>
                        </div>
                    </div> -->
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2, 3])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="../users/annex_list.php">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Sedes</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2, 3])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="../users/search_students.php">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Alumnos</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2, 3])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="../institutions/scheduled_activities.php">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Cronograma de Cursos</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (in_array($id_rol, [2])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="../institutions/estadisticas.php">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Datos Estadisticos</span>
                    </a>
                </li>
            <?php endif; ?>


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                        <?= htmlspecialchars($nombreUsuario) ?>
                                        <br>
                                        <small class="text-muted"><?= htmlspecialchars($rolNombre) ?></small>
                                    </span>
                                <img class="img-profile rounded-circle"
                                    src="../assets/img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <!-- <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Perfil
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Configuración
                                </a> -->
                            
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../../controllers/logout.php" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar sesión
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
