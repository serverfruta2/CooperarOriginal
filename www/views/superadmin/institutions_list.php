<?php
session_start();
if (isset( $_SESSION)) {
    if (( $_SESSION['id_rol']) == "" or  $_SESSION['id_rol'] != '1') {
        // var_dump($_SESSION['rol']);
        // exit;
        // ob_start();
        
            echo '<script type="text/javascript">';
            echo 'window.location.href="../login.php";';
            echo '</script>';
            exit();
    } 
} else {
        echo '<script type="text/javascript">';
        echo 'window.location.href="../login.php";';
        echo '</script>';
        exit();
}

require_once '../../models/InstitutionsModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$datosInstitucion = obtenerDatosInstitucion();
?>

    <!-- Custom styles for this page -->
    <link href="../assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mt-4 text-center">Instituciones</h1>
            </div>
            <div class="text-right mb-3">
                <a href="../superadmin/institutions_new.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Institución
                </a>
            </div>
        </div>

        <!-- DataTables Example -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Institución</th>
                                <th>CUE/CUIT</th>
                                <th>Dirección</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($datosInstitucion)) {
                                foreach ($datosInstitucion as $row) {
                                    $name = $row['name'] ?? 'Sin nombre';
                                    $entity_code = $row['entity_code'] ?? 'Sin código';
                                    $street = $row['street'] ?? 'Sin calle';
                                    $number = $row['number'] ?? 'Sin número';
                                    $postal_code = $row['postal_code'] ?? 'Sin código postal';
                                    $floor = $row['floor'] ?? 'Sin piso';
                                    $status = $row['status'] ?? 'Desconocido';
                                    ?>
                                    <tr class="center">
                                        <td class="hidden-xs"><?php echo $name; ?></td>
                                        <td class="hidden-xs"><?php echo $entity_code; ?></td>
                                        <td class="hidden-xs"><?php echo $street . " " . $number; ?></td>
                                        <td class="hidden-xs">
                                            <?php echo ($status == 1 ? 'Activo' : 'Inactivo'); ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button type="button" class="btn btn-activate btn-success" title="Activar Institución" data-id="<?php echo $row['id_institution']; ?>">
                                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                            </button>
                                            <button class="btn btn-deactivate btn-warning" title="Desactivar Institución" data-id="<?php echo $row['id_institution']; ?>">
                                                <i class="fas fa-ban" aria-hidden="true"></i>
                                            </button>
                                            <form method="POST" action="edit_institutions.php" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $row['id_institution']; ?>">
                                                <button type="submit" class="btn btn-modificar btn-primary" title="Modificar Institución">
                                                    <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='4'>No se encontraron instituciones.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="message" class="alert alert-info text-center"></div>

<script src="../assets/vendor/jquery/jquery-3.6.0.min.js"></script>
<script src="../assets/js/activeInstitutions.js"></script>

<?php
require_once '../include/footer.php';
?>
