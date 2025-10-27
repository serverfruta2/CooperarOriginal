<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]); // permitís rol 2 y 3


require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<!-- Inicio del contenido -->
<div id="content-wrapper" class="d-flex flex-column min-vh-100">
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Panel de Usuario</h1>

        <div class="row justify-content-center text-center gx-5">

            <!-- Inscripciones -->
            <div class="col-xl-3 col-xl-3 col-md-6 mb-5">
            <a href="form_inscripcion.php" class="text-decoration-none">    
                        <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/inscripciones.jpeg" alt="Inscripciones" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;">
                            <h6 class="text-primary font-weight-bold">Formulario de Inscripciones</h6>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Cursos -->
            <div class="col-xl-3 col-xl-3 col-md-6 mb-5">
                <a href="activities_new.php" class="text-decoration-none">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/cursos.jpeg" alt="Cursos" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;">
                            <h6 class="text-success font-weight-bold">Ingreso de Cursos</h6>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Cuotas -->
            <div class="col-xl-3 col-xl-3 col-md-6 mb-5">
                <a href="../users/search_students.php" class="text-decoration-none">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/cuotas.jpeg" alt="Cuotas" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;">
                            <h6 class="text-warning font-weight-bold">Ingreso de Cuotas</h6>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Balances 
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="balance.php" class="text-decoration-none">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body text-center">
                            <img src="../assets/img/balance.jpeg" alt="Balances" class="img-fluid mb-2" style="max-height: 100px;">
                            <h6 class="text-info font-weight-bold">Balances</h6>
                        </div>
                    </div>
                </a>
            </div>-->

            <!-- anexos --->
             
            <div class="col-xl-3 col-xl-3 col-md-6 mb-5">
                <a href="../users/annex_list.php" class="text-decoration-none">
                        <div class="card shadow h-100 py-2" style="border-left: 4px solid #8e44ad;">
                        <div class="card-body text-center">
                         <img src="../assets/img/sedes.jpeg" alt="Anexos" class="img-fluid mb-2" style="max-height: 180px; object-fit: cover; width: 100%;"> 
                        <h6 class="font-weight-bold" style="color: #8e44ad;">Sedes</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <!--<div class="my-5"></div>-->

        <!-- Buscadores -->
        <!-- <div class="row">

            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <div class="card-header">Buscar Estudiante</div>
                    <div class="card-body">
                        <form action="estudiantes.php" method="get">
                            <input type="text" class="form-control mb-2" name="query" placeholder="Nombre, Apellido o DNI">
                            <button type="submit" class="btn btn-primary btn-block">Buscar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <div class="card-header">Buscar Curso</div>
                    <div class="card-body">
                        <form action="estudiantes.php" method="get">
                            <input type="text" class="form-control mb-2" name="query" placeholder="Nombre del Curso">
                            <button type="submit" class="btn btn-success btn-block">Buscar</button>
                        </form>
                    </div>
                </div>
            </div>

        </div> -->



    </div>
</div>

<?php
require_once '../include/footer.php';
?>
