<?php
require_once '../include/session_check.php';
verificarAcceso([1]); // Solo permite rol 1 (admin)

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<!-- Inicio del contenido -->
<div id="content-wrapper" class="d-flex flex-column min-vh-100">
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Panel de Administración</h1>

        <div class="row justify-content-center text-center gx-5">

            <!-- Instituciones -->
            <div class="col-xl-3 col-md-6 mb-5">
                <a href="institutions_list.php" class="text-decoration-none">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/instituciones.jpeg" alt="Instituciones" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;">
                            <h6 class="text-primary font-weight-bold">Gestión de Instituciones</h6>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Usuarios -->
            <div class="col-xl-3 col-md-6 mb-5">
                <a href="../users/users_list.php" class="text-decoration-none">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/usuarios.jpeg" alt="Usuarios" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;">
                            <h6 class="text-success font-weight-bold">Gestión de Usuarios</h6>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <div class="my-5"></div>

    </div>
</div>

<?php
require_once '../include/footer.php';
?>
